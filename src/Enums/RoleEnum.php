<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Agent role.
 *
 * Used by:
 * - 1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630a.AgentStatusChanged.Role
 * - 1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630a.ConversationAssignee.Role
 */
enum RoleEnum: string
{
    case AGENT = 'AGENT';
    case BOT = 'BOT';
    case SUPERVISOR = 'SUPERVISOR';
}
