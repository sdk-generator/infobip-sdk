<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum FormType2: string
{
    case APPLE = 'APPLE';
    case FACEBOOK = 'FACEBOOK';
    case LIVECHAT = 'LIVECHAT';
    case OPTIN = 'OPT_IN';
    case OPTOUT = 'OPT_OUT';
}
