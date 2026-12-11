<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Choose if you want to show DTMF inputs in Voice reports and logs. Options are: ALWAYS (always send - default value), MASKED (send masked - xxxx will be shown in reports and logs), NEVER (don't send - DTMF inputs will not be shown in reports and logs).
 *
 * Used by:
 * - 13d6cf838c63455fe28fcf6ab1b4447c03d816f87ce89525d3cd759ca08a7b1a.SendToReports
 */
enum SendToReportsEnum: string
{
    case ALWAYS = 'ALWAYS';
    case MASKED = 'MASKED';
    case NEVER_ = 'NEVER';
}
