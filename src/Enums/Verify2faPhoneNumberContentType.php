<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum Verify2faPhoneNumberContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationXml = 'application/xml';
}
