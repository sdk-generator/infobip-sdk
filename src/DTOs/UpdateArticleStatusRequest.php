<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\WorkflowStatus;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UpdateArticleStatusRequest extends DTO
{
    #[Required]
    public WorkflowStatus $status;
}
