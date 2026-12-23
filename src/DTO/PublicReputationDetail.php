<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{DesirabilityMetric, PublicHiyaFlagStatus};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PublicReputationDetail extends DTO
{
    public DesirabilityMetric $desirabilityMetric;

    public DesirabilityMetric $engagementMetric;

    public string $flagCategory;

    #[Required]
    public PublicHiyaFlagStatus $flagStatus;

    public DesirabilityMetric $maturityMetric;

    public DesirabilityMetric $reactionMetric;
}
