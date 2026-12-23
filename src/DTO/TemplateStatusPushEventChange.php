<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{Reason, Status, Type20};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TemplateStatusPushEventChange extends DTO
{
    #[Required]
    public Type20 $type;

    public Status $newStatus;

    public Reason $reason;
}
