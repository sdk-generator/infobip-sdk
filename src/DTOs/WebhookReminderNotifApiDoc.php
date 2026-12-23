<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{Status13, Type23};
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class WebhookReminderNotifApiDoc extends DTO
{
    #[Required, Format('int32')]
    public int $daysUntilRejection;

    #[Required]
    public string $id;

    #[Required]
    public Status13 $status;

    #[Required]
    public Type23 $type;
}
