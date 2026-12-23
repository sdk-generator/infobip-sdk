<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Number\Resource1\Notify;

enum PostContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationXml = 'application/xml';
}
