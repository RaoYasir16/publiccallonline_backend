<?php

namespace Database\Seeders;

use App\Services\AdminService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * @var AdminService $service
     */
    private AdminService $service;

    /**
     * Constructor
     *
     * @param AdminService $service
     */
    public function __construct(AdminService $service)
    {
        $this->service = $service;
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->service->updateOrCreate([
            'email' => 'info@publiccallonline.com',
        ], [
            'name' => 'Super Admin',
            'email' => 'info@publiccallonline.com',
            'password' => Hash::make("11223344"),
            'email_verified_at' => now(),
        ]);
    }
}
