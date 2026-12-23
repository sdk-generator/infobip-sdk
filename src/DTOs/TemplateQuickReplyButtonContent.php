<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TemplateQuickReplyButtonContent extends DTO
{
    #[Required]
    public string $type;

    #[Length(min: 1, max: 128)]
    public string $parameter;
}
