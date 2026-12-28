<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Number\Resource1\Notify\Post;

enum ContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationXml = 'application/xml';
}
