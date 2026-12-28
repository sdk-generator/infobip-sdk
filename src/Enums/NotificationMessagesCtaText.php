<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum NotificationMessagesCtaText: string
{
    case ALLOW = 'ALLOW';
    case GET = 'GET';
    case GETUPDATES = 'GET_UPDATES';
    case OPTIN = 'OPT_IN';
    case SIGNUP = 'SIGN_UP';
}
