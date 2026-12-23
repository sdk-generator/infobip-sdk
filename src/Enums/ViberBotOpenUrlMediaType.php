<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ViberBotOpenUrlMediaType: string
{
    case BROWSERMEDIA = 'BROWSER_MEDIA';
    case GIF = 'GIF';
    case IMAGE = 'IMAGE';
    case VIDEO = 'VIDEO';
}
