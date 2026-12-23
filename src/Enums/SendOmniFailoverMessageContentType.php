<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum SendOmniFailoverMessageContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationXml = 'application/xml';
}
