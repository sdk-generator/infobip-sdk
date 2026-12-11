<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * List of permissions this API key has granted. Default permission is 'PUBLIC_API'. API key cannot be created with both 'PUBLIC_API' and 'WEB_SDK' permissions. API key cannot be created with both permissions and a collection of Applications and/or Entities in <code>platform</code>.
 *
 * Used by:
 * - bb8af9c2d2d4d677e25555100e31662e23d86ede8b5d73bbf4974b4decdd08d7.CreateApiKeyRequest.PermissionsItem
 * - bb8af9c2d2d4d677e25555100e31662e23d86ede8b5d73bbf4974b4decdd08d7.UpdateApiKeyRequest.PermissionsItem
 */
enum PermissionsEnum: string
{
    case Value2FACLIENT = '2FA_CLIENT';
    case PUBLICAPI = 'PUBLIC_API';
    case WEBSDK = 'WEB_SDK';
}
