<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Type of the URL open application. It is used to define how URL will be opened on a mobile phone. Following options are available:
 * * `BROWSER`: Browser will be used on a mobile phone to open URL. If application not specified or if device does not support webviews, URL will be opened using browser.
 * * `WEBVIEW`: Integrated webview window will be used on a mobile phone to open URL.
 *
 * Used by:
 * - b839d8c276f6f1ef62ce2dce758ba402953b31f455d6d08549a7147d79f50d62.OpenUrlApplicationType
 * - c4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913.OpenUrlApplicationType
 */
enum OpenUrlApplicationTypeEnum: string
{
    case BROWSER = 'BROWSER';
    case WEBVIEW = 'WEBVIEW';
}
