<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{Reason, TemplateCategoryPushEventChangeType};
use \InfobipSDK\Enums\TemplateStatusPushEventChange\Status;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TemplateStatusPushEventChange extends DTO
{
    #[Required]
    public TemplateCategoryPushEventChangeType $type;

    #[Required]
    public Status $newStatus;

    public Reason $reason;
}
