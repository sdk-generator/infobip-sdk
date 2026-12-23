<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum MessagesApiOpenUrlButtonOpenIn: string
{
    case BROWSER = 'BROWSER';
    case WEBVIEWFULL = 'WEBVIEW_FULL';
    case WEBVIEWHALF = 'WEBVIEW_HALF';
    case WEBVIEWTALL = 'WEBVIEW_TALL';
}
