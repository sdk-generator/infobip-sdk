<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{
    PublicHiyaFlagStatus, PublicReputationDetailDesirabilityMetric, PublicReputationDetailEngagementMetric,
    PublicReputationDetailMaturityMetric, PublicReputationDetailReactionMetric
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PublicReputationDetail extends DTO
{
    public PublicReputationDetailDesirabilityMetric $desirabilityMetric;

    public PublicReputationDetailEngagementMetric $engagementMetric;

    public string $flagCategory;

    #[Required]
    public PublicHiyaFlagStatus $flagStatus;

    public PublicReputationDetailMaturityMetric $maturityMetric;

    public PublicReputationDetailReactionMetric $reactionMetric;
}
