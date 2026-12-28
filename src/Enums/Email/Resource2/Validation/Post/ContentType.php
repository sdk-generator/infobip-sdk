<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Email\Resource2\Validation\Post;

enum ContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationXWwwFormUrlencoded = 'application/x-www-form-urlencoded';
}
