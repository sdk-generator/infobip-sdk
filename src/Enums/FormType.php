<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum FormType: string
{
    case APPLE = 'APPLE';
    case CSAT = 'CSAT';
    case FACEBOOK = 'FACEBOOK';
    case LIVECHAT = 'LIVECHAT';
    case OPTIN = 'OPT_IN';
    case OPTOUT = 'OPT_OUT';
    case WAFLOW = 'WA_FLOW';
}
