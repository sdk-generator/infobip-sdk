<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Specifies which security protocols should be used to send a HTTP request. Multiple options can be used.
 *
 * Used by:
 * - 6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f.NoIdProfileRequest.EnabledSSLProtocolsItem
 * - 6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f.ProfileRequest.EnabledSSLProtocolsItem
 * - 6e71a232d29cf86cbe8cd24bd719c2050de4613347854f985c920dd3d0d3e33f.ProfileResponse.EnabledSSLProtocolsItem
 */
enum EnabledSSLProtocolsEnum: string
{
    case TLSv12 = 'TLSv1.2';
    case TLSv13 = 'TLSv1.3';
}
