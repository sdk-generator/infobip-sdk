<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{Reason, Status4, Type28};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TemplateStatusPushEventChange extends DTO
{
    #[Required]
    public Type28 $type;

    public Status4 $newStatus;

    public Reason $reason;
}
