<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\PhoneNumberRequest;

enum NumberType: string
{
    case EXTERNALSMS = 'EXTERNAL_SMS';
    case EXTERNALVOICE = 'EXTERNAL_VOICE';
}
