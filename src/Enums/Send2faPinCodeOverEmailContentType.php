<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum Send2faPinCodeOverEmailContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationXml = 'application/xml';
}
