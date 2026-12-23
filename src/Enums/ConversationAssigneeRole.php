<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum ConversationAssigneeRole: string
{
    case AGENT = 'AGENT';
    case BOT = 'BOT';
    case SUPERVISOR = 'SUPERVISOR';
}
