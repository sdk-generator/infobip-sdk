<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Live Chat customer authentication type.
 *
 * Used by:
 * - 1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630a.AuthenticationType
 */
enum AuthenticationTypeEnum: string
{
    case EMAIL = 'EMAIL';
    case EXTERNALID = 'EXTERNAL_ID';
    case NOTAUTHENTICATED = 'NOT_AUTHENTICATED';
    case PHONE = 'PHONE';
}
