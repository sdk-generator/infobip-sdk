<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ExternalAutomaticReviewResultsCampaignErrors;
use \InfobipSDK\Enums\ExternalAutomaticReviewStatus;
use \SDKRuntime\Models\DTO;

final class ExternalAutomaticReviewResults extends DTO
{
    public ExternalAutomaticReviewResultsCampaignErrors $campaignErrors;

    public ExternalAutomaticReviewStatus $reviewStatus;
}
