<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\People\Resource3\Events\Post;

enum ContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationJsonPatchJson = 'application/json-patch+json';
    case TextJson = 'text/json';
}
