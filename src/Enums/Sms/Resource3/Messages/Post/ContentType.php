<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Sms\Resource3\Messages\Post;

enum ContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationXml = 'application/xml';
}
