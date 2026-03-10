<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Container\Attributes\Database;
use Illuminate\Support\Facades\Http;

class GenerateNewLocation extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:generate-new-location';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $response = Http::get('https://provinces.open-api.vn/api/v2?depth=2');
        if (!$response->successful()){
            $this->error('Cannot fetch location api.');
        }
        $path = database_path('data/address/address.json');
        file_put_contents($path,json_encode($response->json(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        $this->info("Saved to {$path}");
    }
}
