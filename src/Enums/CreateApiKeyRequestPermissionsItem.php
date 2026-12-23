<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum CreateApiKeyRequestPermissionsItem: string
{
    case N2FACLIENT = '2FA_CLIENT';
    case PUBLICAPI = 'PUBLIC_API';
    case WEBSDK = 'WEB_SDK';
}
