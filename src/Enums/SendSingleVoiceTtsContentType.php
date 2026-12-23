<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum SendSingleVoiceTtsContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationXml = 'application/xml';
    case ApplicationXWwwFormUrlencoded = 'application/x-www-form-urlencoded';
}
