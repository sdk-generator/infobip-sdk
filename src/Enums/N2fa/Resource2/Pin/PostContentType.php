<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\N2fa\Resource2\Pin;

enum PostContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationXml = 'application/xml';
}
