<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Sms\Resource1\Bulks\Status;

enum PutContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationXml = 'application/xml';
}
