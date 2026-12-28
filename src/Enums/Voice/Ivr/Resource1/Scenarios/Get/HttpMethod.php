<?php
declare(strict_types=1);

namespace InfobipSDK\Enums\Voice\Ivr\Resource1\Scenarios\Get;

enum HttpMethod: string
{
    case DELETE = 'DELETE';
    case GET = 'GET';
    case PATCH = 'PATCH';
    case POST = 'POST';
    case PUT = 'PUT';
}
