<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Cc99cb7b0e48638be90df2dee94fb1aaadb95bcd09a6944a79bd00ca6a59df77NotificationType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Cc99cb7b0e48638be90df2dee94fb1aaadb95bcd09a6944a79bd00ca6a59df77MarketingMessageClick extends DTO
{
    #[Required]
    public string $campaignId;

    #[Required]
    public string $clickedAt;

    #[Required]
    public string $from;

    #[Required]
    public string $messageId;

    #[Required]
    public Cc99cb7b0e48638be90df2dee94fb1aaadb95bcd09a6944a79bd00ca6a59df77NotificationType $notificationType;

    #[Required]
    public string $to;
}
