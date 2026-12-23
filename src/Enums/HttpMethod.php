<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum HttpMethod: string
{
    case DELETE = 'DELETE';
    case GET = 'GET';
    case PATCH = 'PATCH';
    case POST = 'POST';
    case PUT = 'PUT';
}
