<?php

declare(strict_types=1);

use App\Enum\Order\OrderStatus;
use App\Models\Category;
use App\Models\Product;
use App\Models\Shop;
use App\Models\User;
use App\Models\UserAddress;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use Illuminate\Support\Str;

test('it can fetch categories hierarchical structure', function () {
    $parent = Category::query()->create([
        'name' => 'Electronics',
        'slug' => 'electronics',
    ]);

    $child = Category::query()->create([
        'name' => 'Phones',
        'slug' => 'phones',
        'parent_id' => $parent->id,
    ]);

    $response = $this->getJson(route('categories.index'));

    $response->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'data' => [
                'data' => [
                    '*' => ['id', 'name', 'slug', 'parent_id', 'children'],
                ],
            ],
        ]);

    expect($response->json('data.data.0.children.0.name'))->toBe('Phones');
});

test('it can register and update a shop', function () {
    $user = User::factory()->create();

    // Register Shop
    $registerResponse = $this->actingAs($user)
        ->postJson(route('seller.shop.store'), [
            'name' => 'GadgetWorld',
            'slug' => 'gadgetworld',
            'description' => 'Best gadgets online',
        ]);

    $registerResponse->assertStatus(200)
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.name', 'GadgetWorld');

    $shopId = $registerResponse->json('data.id');

    // Update Shop
    $updateResponse = $this->actingAs($user)
        ->postJson(route('seller.shop.update', ['id' => $shopId]), [
            'name' => 'GadgetWorld Updated',
            'slug' => 'gadgetworld-updated',
            'description' => 'Best gadgets updated',
        ]);

    $updateResponse->assertStatus(200)
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.name', 'GadgetWorld Updated');
});

test('it can manage products as a seller', function () {
    $user = User::factory()->create();
    
    $shop = Shop::query()->create([
        'user_id' => $user->id,
        'name' => 'Shop Test',
        'slug' => 'shop-test',
        'active' => true,
    ]);

    $category = Category::query()->create([
        'name' => 'Computers',
        'slug' => 'computers',
    ]);

    // Create Product
    $createResponse = $this->actingAs($user)
        ->postJson(route('seller.products.store'), [
            'category_id' => $category->id,
            'name' => 'MacBook Pro',
            'slug' => 'macbook-pro',
            'description' => 'Powerful laptop',
            'price' => 120000000,
            'stock' => 10,
            'active' => true,
        ]);

    $createResponse->assertStatus(200)
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.name', 'MacBook Pro');

    $productId = $createResponse->json('data.id');

    // List Seller Products
    $listResponse = $this->actingAs($user)
        ->getJson(route('seller.products.index'));

    $listResponse->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'data' => [
                'data' => [
                    '*' => ['id', 'name', 'price', 'stock'],
                ],
            ],
        ]);

    // Update Product
    $updateResponse = $this->actingAs($user)
        ->postJson(route('seller.products.update', ['id' => $productId]), [
            'category_id' => $category->id,
            'name' => 'MacBook Pro M3',
            'slug' => 'macbook-pro-m3',
            'description' => 'Supercharged laptop',
            'price' => 135000000,
            'stock' => 8,
            'active' => true,
        ]);

    $updateResponse->assertStatus(200)
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.name', 'MacBook Pro M3');

    // Delete Product
    $deleteResponse = $this->actingAs($user)
        ->postJson(route('seller.products.destroy', ['id' => $productId]));

    $deleteResponse->assertStatus(200)
        ->assertJsonPath('success', true);
});

test('it can search and view products as a buyer', function () {
    $category = Category::query()->create([
        'name' => 'Clothes',
        'slug' => 'clothes',
    ]);

    $product = Product::query()->create([
        'category_id' => $category->id,
        'name' => 'Cotton Shirt',
        'slug' => 'cotton-shirt',
        'price' => 25000,
        'stock' => 100,
        'active' => true,
    ]);

    // List products
    $indexResponse = $this->getJson(route('products.index', ['search' => 'Cotton']));
    $indexResponse->assertStatus(200)
        ->assertJsonPath('success', true);
    expect($indexResponse->json('data.data.0.name'))->toBe('Cotton Shirt');

    // Show detail
    $showResponse = $this->getJson(route('products.show', ['id' => $product->id]));
    $showResponse->assertStatus(200)
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.id', $product->id);
});

test('it can manage cart and perform checkout', function () {
    $buyer = User::factory()->create();
    
    $category = Category::query()->create([
        'name' => 'Snacks',
        'slug' => 'snacks',
    ]);

    $product = Product::query()->create([
        'category_id' => $category->id,
        'name' => 'Potato Chips',
        'slug' => 'potato-chips',
        'price' => 1500,
        'stock' => 50,
        'active' => true,
    ]);

    // Add to Cart
    $addResponse = $this->actingAs($buyer)
        ->postJson(route('cart.store'), [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

    $addResponse->assertStatus(200)
        ->assertJsonPath('success', true);

    // View Cart
    $viewResponse = $this->actingAs($buyer)
        ->getJson(route('cart.index'));

    $viewResponse->assertStatus(200)
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.subtotal', 3000);

    $cartItemId = $viewResponse->json('data.items.0.id');

    // Update Cart Quantity
    $updateResponse = $this->actingAs($buyer)
        ->postJson(route('cart.update', ['id' => $cartItemId]), [
            'quantity' => 5,
        ]);

    $updateResponse->assertStatus(200)
        ->assertJsonPath('success', true);

    // Perform Checkout
    $province = \App\Models\Province::query()->create([
        'province_name' => 'Hanoi',
    ]);

    $ward = \App\Models\Ward::query()->create([
        'province_id' => $province->id,
        'ward_name' => 'Hoan Kiem',
    ]);

    $address = UserAddress::query()->create([
        'user_id' => $buyer->id,
        'province_id' => $province->id,
        'ward_id' => $ward->id,
        'receiver_name' => 'John Doe',
        'receiver_phone' => '0987654321',
        'detail_location' => '123 Fake Street',
    ]);

    $checkoutResponse = $this->actingAs($buyer)
        ->postJson(route('orders.store'), [
            'address_id' => $address->id,
        ]);

    $checkoutResponse->assertStatus(200)
        ->assertJsonPath('success', true)
        ->assertJsonPath('data.total_amount', 7500);

    // Verify stock was reduced
    $updatedProduct = Product::query()->find($product->id);
    expect($updatedProduct->stock)->toBe(45);
});
