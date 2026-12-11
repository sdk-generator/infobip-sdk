<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Used by:
 * - 14dcd0f25fe0ff2584924b9f91668496573ab31a7e8cac75f9f81e79874514cb.ViberBotOpenUrlSettingsActionButton
 */
enum ViberBotOpenUrlSettingsActionButtonEnum: string
{
    case FORWARD = 'FORWARD';
    case NONE = 'NONE';
    case OPENEXTERNALLY = 'OPEN_EXTERNALLY';
    case SEND = 'SEND';
    case SENDTOBOT = 'SEND_TO_BOT';
}
