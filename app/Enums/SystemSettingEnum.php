<?php

namespace App\Enums;

enum SystemSettingEnum: string
{
    case COMPANY_NAME = 'company_name';
    case COMPANY_LOGO = 'company_logo';
    case COMPANY_ADDRESS = 'company_address';
    case COMPANY_PHONE = 'company_phone';
    case COMPANY_EMAIL = 'company_email';
    case COMPANY_WHATSAPP = 'company_whatsapp';
    case TERMS_AND_CONDITIONS = 'terms_and_conditions';
    case PRIVACY_POLICY = 'privacy_policy';
    case ABOUT_US = 'about_us';
    case PLAY_STORE_CONFIG = 'play_store_config';
    case APP_STORE_CONFIG = 'app_store_config';
    case APPLE_LOGIN_CONFIG = 'apple_login_config';
}
