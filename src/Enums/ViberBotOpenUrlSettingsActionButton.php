<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ViberBotOpenUrlSettingsActionButton: string
{
    case FORWARD = 'FORWARD';
    case NONE = 'NONE';
    case OPENEXTERNALLY = 'OPEN_EXTERNALLY';
    case SEND = 'SEND';
    case SENDTOBOT = 'SEND_TO_BOT';
}
