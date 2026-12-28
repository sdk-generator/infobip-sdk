<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\N2fa\Resource2\Applications\ByAppId\Email\Messages\Post;

enum ContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationXml = 'application/xml';
}
