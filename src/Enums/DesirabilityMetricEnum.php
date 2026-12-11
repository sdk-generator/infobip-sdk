<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Do recipients answer calls from this number?
 *
 * Used by:
 * - eb9826dda36bfa834ba8eec2d30e3749cbed4dee9bcabc5eb783ccaddacf60a3.PublicReputationDetail.DesirabilityMetric
 * - eb9826dda36bfa834ba8eec2d30e3749cbed4dee9bcabc5eb783ccaddacf60a3.PublicReputationDetail.EngagementMetric
 * - eb9826dda36bfa834ba8eec2d30e3749cbed4dee9bcabc5eb783ccaddacf60a3.PublicReputationDetail.MaturityMetric
 * - eb9826dda36bfa834ba8eec2d30e3749cbed4dee9bcabc5eb783ccaddacf60a3.PublicReputationDetail.ReactionMetric
 */
enum DesirabilityMetricEnum: string
{
    case GOOD = 'GOOD';
    case NORMAL = 'NORMAL';
    case POOR = 'POOR';
    case UNKNOWN = 'UNKNOWN';
    case VERYPOOR = 'VERY_POOR';
}
