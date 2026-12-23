<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\TemplateStatus3;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TemplateUpdateEvent extends DTO
{
    #[Required]
    public string $comment;

    #[Required]
    public string $name;

    #[Required]
    public TemplateStatus3 $templateStatus;

    #[Required]
    public string $updatedAt;
}
