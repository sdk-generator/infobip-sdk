<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum PrimaryButtonActionType: string
{
    case DEEPLINK = 'DEEP_LINK';
    case OPENURLINBROWSER = 'OPEN_URL_IN_BROWSER';
    case WEBVIEWURL = 'WEB_VIEW_URL';
}
