<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Allowed markup HTTP method.
 *
 * Used by:
 * - 287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8.MarkupHttpMethod
 * - 7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553.HttpMethod
 */
enum MarkupHttpMethodEnum: string
{
    case GET = 'GET';
    case POST = 'POST';
}
