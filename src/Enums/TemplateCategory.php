<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum TemplateCategory: string
{
    case OTP = 'OTP';
    case TRANSACTIONAL = 'TRANSACTIONAL';
}
