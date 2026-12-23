<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ContactInformationTypeV3Upsert: string
{
    case EMAIL = 'EMAIL';
    case PHONE = 'PHONE';
}
