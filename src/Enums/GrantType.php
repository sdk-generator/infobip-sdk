<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum GrantType: string
{
    case AuthorizationCode = 'authorization_code ';
    case ClientCredentials = 'client_credentials';
}
