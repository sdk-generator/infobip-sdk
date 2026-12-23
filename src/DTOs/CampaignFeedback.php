<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{CampaignFeedbackRejectionDetails, Strings};
use \SDKRuntime\Models\DTO;

final class CampaignFeedback extends DTO
{
    public string $rejectionDate;

    public CampaignFeedbackRejectionDetails $rejectionDetails;

    public Strings $rejectionReasons;
}
