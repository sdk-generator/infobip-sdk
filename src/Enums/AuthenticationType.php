<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum AuthenticationType: string
{
    case EMAIL = 'EMAIL';
    case EXTERNALID = 'EXTERNAL_ID';
    case NOTAUTHENTICATED = 'NOT_AUTHENTICATED';
    case PHONE = 'PHONE';
}
