<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Agent role.
 *
 * Used by:
 * - 59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187.AgentRole
 * - Ccaas.Resource1.Agents.Get.Query.Role
 */
enum AgentRoleEnum: string
{
    case AGENT = 'AGENT';
    case SUPERVISOR = 'SUPERVISOR';
}
