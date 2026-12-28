<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum RcsDlrTrafficType: string
{
    case BASIC = 'BASIC';
    case P2ACONVERSATION = 'P2A_CONVERSATION';
    case P2AINTERACTIVESESSION = 'P2A_INTERACTIVE_SESSION';
    case RICH = 'RICH';
    case RICHMEDIA = 'RICH_MEDIA';
    case SINGLE = 'SINGLE';
}
