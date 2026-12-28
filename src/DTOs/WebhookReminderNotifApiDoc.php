<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{WebhookReminderNotifApiDocStatus, WebhookReminderNotifApiDocType};
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class WebhookReminderNotifApiDoc extends DTO
{
    #[Required, Format('int32')]
    public int $daysUntilRejection;

    #[Required]
    public string $id;

    #[Required]
    public WebhookReminderNotifApiDocStatus $status;

    #[Required]
    public WebhookReminderNotifApiDocType $type;
}
