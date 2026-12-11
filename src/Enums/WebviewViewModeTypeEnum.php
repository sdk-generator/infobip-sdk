<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Type of the webview's view mode. It must be defined when `application` is set to `WEBVIEW`. Following options are available:
 * * `FULL`: The web page takes up the full screen on a mobile phone.
 * * `HALF`: The web page takes up half of the screen on a mobile phone.
 * * `TALL`: The web page takes up three quarters of the screen on a mobile phone.
 *
 * Used by:
 * - b839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62.WebviewViewModeType
 * - c4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913.WebviewViewModeType
 */
enum WebviewViewModeTypeEnum: string
{
    case FULL = 'FULL';
    case HALF = 'HALF';
    case TALL = 'TALL';
}
