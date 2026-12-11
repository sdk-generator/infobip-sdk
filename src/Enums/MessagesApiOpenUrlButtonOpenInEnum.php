<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Options available for RCS. Type of the URL open application. It is used to define how URL will be opened on a mobile phone. If it is not specified or if device does not support webviews, URL will be opened using browser. Following options are available:
 * * `BROWSER`: Browser will be used on a mobile phone to open URL.
 * * `WEBVIEW_FULL`: Integrated webview window will be used on a mobile phone to open URL. The web page takes up the full screen on a mobile phone.
 * * `WEBVIEW_HALF`: Integrated webview window will be used on a mobile phone to open URL. The web page takes up half of the screen on a mobile phone.
 * * `WEBVIEW_TALL`: Integrated webview window will be used on a mobile phone to open URL. The web page takes up three quarters of the screen on a mobile phone.
 *
 * Used by:
 * - 899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708f.MessagesApiOpenUrlButtonOpenIn
 */
enum MessagesApiOpenUrlButtonOpenInEnum: string
{
    case BROWSER = 'BROWSER';
    case WEBVIEWFULL = 'WEBVIEW_FULL';
    case WEBVIEWHALF = 'WEBVIEW_HALF';
    case WEBVIEWTALL = 'WEBVIEW_TALL';
}
