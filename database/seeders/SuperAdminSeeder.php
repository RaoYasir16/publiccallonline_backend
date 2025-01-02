<?php

namespace Database\Seeders;

use App\Services\UserService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * @var UserService $service
     */
    private UserService $service;

    /**
     * Constructor
     *
     * @param UserService $service
     */
    public function __construct(UserService $service)
    {
        $this->service = $service;
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->service->updateOrCreate([
            'email' => 'super@pco.com',
        ], [
            'name' => 'Super Admin',
            'email' => 'super@pco.com',
            'password' => Hash::make("11223344"),
            'email_verified_at' => now(),
        ]);
    }
}
