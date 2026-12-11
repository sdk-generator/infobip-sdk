<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * `WEB_VIEW_URL` - opening of the external web content in webView, `OPEN_URL_IN_BROWSER` - opening of the external web content in device browser, `DEEP_LINK` - opening of particular mobile app screen over deep link.
 *
 * Used by:
 * - be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742.PrimaryButtonActionType
 */
enum PrimaryButtonActionTypeEnum: string
{
    case DEEPLINK = 'DEEP_LINK';
    case OPENURLINBROWSER = 'OPEN_URL_IN_BROWSER';
    case WEBVIEWURL = 'WEB_VIEW_URL';
}
