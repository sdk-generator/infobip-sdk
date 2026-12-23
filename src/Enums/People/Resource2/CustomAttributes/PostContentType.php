<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\People\Resource2\CustomAttributes;

enum PostContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationXml = 'application/xml';
}
