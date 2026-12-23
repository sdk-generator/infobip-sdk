<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum PublicReputationDetailEngagementMetric: string
{
    case GOOD = 'GOOD';
    case NORMAL = 'NORMAL';
    case POOR = 'POOR';
    case UNKNOWN = 'UNKNOWN';
    case VERYPOOR = 'VERY_POOR';
}
