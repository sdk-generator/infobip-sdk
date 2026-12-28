<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum RcsConvStartedTrafficType: string
{
    case A2PCONVERSATION = 'A2P_CONVERSATION';
    case A2PINTERACTIVESESSION = 'A2P_INTERACTIVE_SESSION';
    case P2AINTERACTIVESESSION = 'P2A_INTERACTIVE_SESSION';
}
