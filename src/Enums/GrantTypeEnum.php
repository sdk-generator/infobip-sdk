<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Grant type as defined by the OAuth framework.
 *
 * Used by:
 * - b1075107f5bba728f6a701eb8a72357dfcf0d9c4405dd06e85e56496153a8d2f.GrantType
 */
enum GrantTypeEnum: string
{
    case AuthorizationCode = 'authorization_code ';
    case ClientCredentials = 'client_credentials';
}
