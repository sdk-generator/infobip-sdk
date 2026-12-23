<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    DesirabilityMetric, N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611PublicHiyaFlagStatus
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Eb9826dda36bfa834ba8eec2d30e3749cbed4dee9bcabc5eb783ccaddacf60a3PublicReputationDetail extends DTO
{
    public DesirabilityMetric $desirabilityMetric;

    public DesirabilityMetric $engagementMetric;

    public string $flagCategory;

    #[Required]
    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611PublicHiyaFlagStatus $flagStatus;

    public DesirabilityMetric $maturityMetric;

    public DesirabilityMetric $reactionMetric;
}
