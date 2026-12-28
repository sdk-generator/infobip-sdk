<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Tts\Resource3\Single\Post;

enum ContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationXml = 'application/xml';
    case ApplicationXWwwFormUrlencoded = 'application/x-www-form-urlencoded';
}
