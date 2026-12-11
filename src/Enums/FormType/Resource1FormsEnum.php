<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\FormType;

/**
 * Used by:
 * - Forms.Resource1.Forms.Get.Query.FormType
 */
enum Resource1FormsEnum: string
{
    case APPLE = 'APPLE';
    case FACEBOOK = 'FACEBOOK';
    case LIVECHAT = 'LIVECHAT';
    case OPTIN = 'OPT_IN';
    case OPTOUT = 'OPT_OUT';
}
