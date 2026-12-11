<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Agent availability.
 *
 * Used by:
 * - 1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630a.AgentStatus.Group
 * - 59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187.AgentStatusGroup
 * - Ccaas.Resource1.Agents.Get.Query.Availability
 * - Ccaas.Resource1.Agents.Get.Query.Status
 */
enum AgentStatusGroupEnum: string
{
    case ACTIVE = 'ACTIVE';
    case AWAY = 'AWAY';
    case BUSY = 'BUSY';
    case INVISIBLE = 'INVISIBLE';
}
