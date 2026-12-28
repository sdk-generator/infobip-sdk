<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Sms\Resource1\Bulks\Status\Put;

enum ContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationXml = 'application/xml';
}
