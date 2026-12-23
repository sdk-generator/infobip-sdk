<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{ResourceOrderType, Status8};
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class WebhookReminderNotifApiDoc extends DTO
{
    #[Required, Format('int32')]
    public int $daysUntilRejection;

    #[Required]
    public string $id;

    #[Required]
    public Status8 $status;

    #[Required]
    public ResourceOrderType $type;
}
