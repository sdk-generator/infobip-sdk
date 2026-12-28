<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum RcsConversationType: string
{
    case A2P = 'A2P';
    case INTERACTIVESESSIONA2P = 'INTERACTIVE_SESSION_A2P';
    case INTERACTIVESESSIONP2A = 'INTERACTIVE_SESSION_P2A';
    case P2A = 'P2A';
}
