<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Forms\Resource1\Forms\ById\Data;

enum PostContentType: string
{
    case ApplicationJson = 'application/json';
    case ApplicationXWwwFormUrlencoded = 'application/x-www-form-urlencoded';
    case MultipartFormData = 'multipart/form-data';
}
