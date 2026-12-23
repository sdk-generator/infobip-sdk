<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ContactField: string
{
    case EMAIL = 'EMAIL';
    case NAME = 'NAME';
    case PHONE = 'PHONE';
    case PHONETICNAME = 'PHONETIC_NAME';
    case POSTALADDRESS = 'POSTAL_ADDRESS';
}
