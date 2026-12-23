<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{BrandAppealOutcome, BrandAppealStatus};
use \SDKRuntime\Models\DTO;

final class BrandAppealPreview extends DTO
{
    public string $appealId;

    public BrandAppealOutcome $outcome;

    public string $rejectionReason;

    public BrandAppealStatus $status;

    public string $submittedAt;
}
