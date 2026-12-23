<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum SendAdvancedVoiceTtsContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationXml = 'application/xml';
}
