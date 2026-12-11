<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Represents the access level for the domain. Domain can be either owned or have granted permissions.
 *
 * Used by:
 * - 53ea038e2044401649ce25e79296cd97fe7d6f7f97d15a035e41419183f810a1.ApiDomainAccess
 */
enum ApiDomainAccessEnum: string
{
    case GRANTED = 'GRANTED';
    case OWNER = 'OWNER';
}
