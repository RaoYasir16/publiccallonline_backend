<?php

namespace Database\Seeders;

use App\Enums\SystemSettingEnum;
use App\Services\SystemSettingService;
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
            $value = $case->name;
            if ($case == SystemSettingEnum::COMPANY_LOGO) {
                $value = 'logo.png';
            } elseif ($case == SystemSettingEnum::APPLE_LOGIN_CONFIG) {
                $value = json_encode([
                    'login_medium' => 'apple',
                    'status' => true,
                    'client_id' => 'XXXXXX',
                ]);
            } elseif ($case == SystemSettingEnum::MAINTENANCE_MODE) {
                $value = false;
            } elseif ($case == SystemSettingEnum::TIME_FORMAT) {
                $value = 12;
            } elseif ($case == SystemSettingEnum::CURRENCY_SYMBOL) {
                $value = '$';
            } elseif ($case == SystemSettingEnum::CURRENCY_SYMBOL_POSITION) {
                $value = 'left';
            } elseif ($case == SystemSettingEnum::PLAY_STORE_CONFIG) {
                $value = json_encode([
                    "status" => true,
                    "link" => "https://play.google.com/store/apps/details?id=com.example",
                    "min_version" => "1.0.0",
                ]);
            } elseif ($case == SystemSettingEnum::APP_STORE_CONFIG) {
                $value = json_encode([
                    "status" => true,
                    "link" => "https://apps.apple.com/us/app/your-app-name/id1234567890",
                    "min_version" => "1.0.0",
                ]);
            }
            $this->service->updateOrCreate(['key' => $case->value], ['value' => $value]);
        }
    }
}
