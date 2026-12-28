<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ExternalAutomaticReviewErrorArray;
use \InfobipSDK\Enums\ExternalAutomaticReviewStatus;
use \SDKRuntime\Models\DTO;

final class ExternalAutomaticReviewResults extends DTO
{
    public ExternalAutomaticReviewErrorArray $campaignErrors;

    public ExternalAutomaticReviewStatus $reviewStatus;
}
