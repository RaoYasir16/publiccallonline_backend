<?php

namespace App\Services;

use App\Enums\SystemSettingEnum;
use App\Models\SystemSetting;
use App\Repositories\SystemSettingRepository;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SystemSettingService extends BaseService
{
    /**
     * Constructor
     *
     * @param SystemSettingRepository $baseRepository
     */
    public function __construct(SystemSettingRepository $baseRepository)
    {
        parent::__construct($baseRepository);
    }

    /**
     * Update Apps Settings
     *
     * @throws Exception
     */
    public function updateAppsSettings(array $data): void
    {
        try {
            DB::beginTransaction();
            // App Store Settings
            $appStoreSettings = [
                'status' => (bool)($data['app_store_status'] ?? false),
                'min_version' => $data['app_store_min_version'],
                'link' => $data['app_store_link'],
            ];
            $this->updateOrCreate(['key' => SystemSettingEnum::APP_STORE_CONFIG], ['value' => json_encode($appStoreSettings)]);
            // Play Store Settings
            $playStoreSettings = [
                'status' => (bool)($data['play_store_status'] ?? false),
                'min_version' => $data['play_store_min_version'],
                'link' => $data['play_store_link'],
            ];
            $this->updateOrCreate(['key' => SystemSettingEnum::PLAY_STORE_CONFIG], ['value' => json_encode($playStoreSettings)]);

            // Maintenance Mode
            $this->updateOrCreate(
                ['key' => SystemSettingEnum::MAINTENANCE_MODE],
                ['value' => ! empty($data[SystemSettingEnum::MAINTENANCE_MODE->value]) && 'on' === $data[SystemSettingEnum::MAINTENANCE_MODE->value]]
            );

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Update Business Settings
     *
     * @throws Exception
     */
    public function updateBusinessSettings(array $data): void
    {
        try {
            if ( ! empty($data['company_logo'])) {
                $customFileName = 'company-logo.' . $data['company_logo']->getClientOriginalExtension();
                $storagePath = SystemSetting::STORAGE_DIRECTORY . '/' . $customFileName;
                Storage::disk('public')->put($storagePath, file_get_contents($data['company_logo']));
                $data['company_logo'] = $storagePath;
            } else {
                unset($data['company_logo']);
            }
            DB::beginTransaction();
            foreach (SystemSettingEnum::businessSettings() as $case) {
                if ( ! empty($data[$case->value])) {
                    $this->updateorCreate(['key' => $case], ['value' => $data[$case->value]]);
                }
            }
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Updated Content Settings
     *
     * @throws Exception
     */
    public function updateContentSettings(): void
    {
        try {
            DB::beginTransaction();
            foreach (SystemSettingEnum::contentSettings() as $case) {
                if ( ! empty($validatedData[$case->value])) {
                    $this->updateOrCreate(['key' => $case], ['value' => $validatedData[$case->value]]);
                }
            }
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Update Social Login Config
     *
     * @param array $data
     * @return void
     * @throws Exception
     */
    public function updateSocialLoginConfig(array $data): void
    {
        DB::beginTransaction();

        try {
            $socialLoginSettings = $this->allWhereIn('key', SystemSettingEnum::socialLogin());

            // Update or Create Google Login
            $googleLoginConfig = $socialLoginSettings->where('key', SystemSettingEnum::GOOGLE_LOGIN_CONFIG)->first();
            $googleData = [
                'login_medium' => 'google',
                'status' => ! empty($data['google_status']) && 'on' === $data['google_status'],
            ];

            if ($googleLoginConfig) {
                $this->update($googleLoginConfig->id, [
                    'value' => json_encode($googleData),
                ]);
            } else {
                $this->create([
                    'key' => SystemSettingEnum::GOOGLE_LOGIN_CONFIG,
                    'value' => json_encode($googleData),
                ]);
            }

            // Update or Create Apple Login
            $appleLoginConfig = $socialLoginSettings->where('key', SystemSettingEnum::APPLE_LOGIN_CONFIG)->first();
            $appleLoginData = [
                'login_medium' => 'apple',
                'status' => ! empty($data['apple_status']) && 'on' === $data['apple_status'],
                'client_id' => $data['apple_client_id'] ?? 'default_client_id',
                'team_id' => $data['apple_team_id'] ?? 'default_team_id',
                'key' => $data['apple_key'] ?? 'default_key',
                'service_file' => 'no_file_uploaded',
            ];

            if ( ! empty($data['apple_service_file'])) {
                $customFileName = 'apple-service-file.' . $data['apple_service_file']->getClientOriginalExtension();
                $storagePath = SystemSetting::STORAGE_DIRECTORY . '/' . $customFileName;
                Storage::disk('public')->put($storagePath, file_get_contents($data['apple_service_file']));
                $appleLoginData['service_file'] = $storagePath;
            } else {
                $appleLoginData['service_file'] = @json_decode($appleLoginConfig->value)->service_file ?? 'no_file_uploaded';
            }

            if ($appleLoginConfig) {
                $this->update($appleLoginConfig->id, [
                    'value' => json_encode($appleLoginData),
                ]);
            } else {
                $this->create([
                    'key' => SystemSettingEnum::APPLE_LOGIN_CONFIG,
                    'value' => json_encode($appleLoginData),
                ]);
            }

            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Update Other Settings
     *
     * @param $data
     * @return void
     * @throws Exception
     */
    public function updateOtherSettings($data): void
    {
        try {
            DB::beginTransaction();
            foreach (SystemSettingEnum::otherSettings() as $case) {
                if ( ! empty($data[$case->value])) {
                    $this->updateOrCreate(['key' => $case], ['value' => $data[$case->value]]);
                }
            }
            DB::commit();
        } catch (Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
