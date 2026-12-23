<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{DesirabilityMetric, EngagementMetric, MaturityMetric, PublicHiyaFlagStatus, ReactionMetric};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PublicReputationDetail extends DTO
{
    public DesirabilityMetric $desirabilityMetric;

    public EngagementMetric $engagementMetric;

    public string $flagCategory;

    #[Required]
    public PublicHiyaFlagStatus $flagStatus;

    public MaturityMetric $maturityMetric;

    public ReactionMetric $reactionMetric;
}
