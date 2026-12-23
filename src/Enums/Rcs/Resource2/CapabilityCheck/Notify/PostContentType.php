<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Rcs\Resource2\CapabilityCheck\Notify;

enum PostContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationXml = 'application/xml';
}
