<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * List of permissions this API key has granted. This data may be inaccurate. Migrate to new API key management endpoints and use API scopes for fine grained control.
 *
 * Used by:
 * - bb8af9c2d2d4d677e25555100e31662e23d86ede8b5d73bbf4974b4decdd08d7.Permission
 */
enum PermissionEnum: string
{
    case ALL = 'ALL';
    case EXTERNALINTEGRATIONS = 'EXTERNAL_INTEGRATIONS';
    case PEOPLEEVENTSPUBLICCLIENT = 'PEOPLE_EVENTS_PUBLIC_CLIENT';
    case PUSHCLIENT = 'PUSH_CLIENT';
    case TFA = 'TFA';
}
