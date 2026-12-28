<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\NotificationType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AudienceUploadStatus extends DTO
{
    #[Required]
    public string $adAccountId;

    public string $appId;

    public int $approximateCountLowerBound;

    public int $approximateCountUpperBound;

    #[Required]
    public string $batchUploadingStatus;

    public string $businessId;

    #[Required]
    public string $customAudienceId;

    #[Required]
    public NotificationType $notificationType;

    public int $numRows;

    #[Required]
    public string $pageId;

    #[Required]
    public string $reportedAt;
}
