<?php

namespace Database\Seeders;

use App\Enums\SystemSettingEnum;
use App\Services\SystemSettingService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SystemSettingSeeder extends Seeder
{
    /**
     * @var SystemSettingService $service
     */
    private SystemSettingService $service;

    /**
     * Constructor
     *
     * @param SystemSettingService $service
     */
    public function __construct(SystemSettingService $service)
    {
        $this->service = $service;
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (SystemSettingEnum::cases() as $case) {
            $this->service->updateOrCreate(['key' => $case->value], ['value' => $case->name]);
        }
    }
}
