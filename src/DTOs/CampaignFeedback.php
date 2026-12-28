<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{RejectionReasonArray, Strings};
use \SDKRuntime\Models\DTO;

final class CampaignFeedback extends DTO
{
    public string $rejectionDate;

    public RejectionReasonArray $rejectionDetails;

    public Strings $rejectionReasons;
}
