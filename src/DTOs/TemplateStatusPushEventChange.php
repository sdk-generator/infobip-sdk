<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{Reason, Status4, TemplateStatusPushEventChangeType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TemplateStatusPushEventChange extends DTO
{
    #[Required]
    public TemplateStatusPushEventChangeType $type;

    public Status4 $newStatus;

    public Reason $reason;
}
