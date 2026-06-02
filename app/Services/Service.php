<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\User;

abstract class Service
{
    /**
     * @var User|null
     */
    protected ?User $user = null;

    /**
     * @var array<string, static>
     */
    protected static array $instances = [];

    /**
     * Get instance of the service
     *
     * @return static
     */
    public static function getInstance(): static
    {
        $class = static::class;
        if (!isset(self::$instances[$class])) {
            self::$instances[$class] = new static();
        }
        return self::$instances[$class];
    }

    /**
     * Set user context for the service
     *
     * @param User|null $user
     * @return $this
     */
    public function withUser(?User $user): static
    {
        $this->user = $user;
        return $this;
    }
}
