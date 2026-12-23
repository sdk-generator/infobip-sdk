<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Cc99cb7b0e48638be90df2dee94fb1aaadb95bcd09a6944a79bd00ca6a59df77NotificationType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Cc99cb7b0e48638be90df2dee94fb1aaadb95bcd09a6944a79bd00ca6a59df77AudienceUploadStatus extends DTO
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
    public Cc99cb7b0e48638be90df2dee94fb1aaadb95bcd09a6944a79bd00ca6a59df77NotificationType $notificationType;

    public int $numRows;

    #[Required]
    public string $pageId;

    #[Required]
    public string $reportedAt;
}
