<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class TemplateTextHeaderContent extends DTO
{
    #[Required]
    public string $type;

    #[Required, Length(min: 1)]
    public string $placeholder;
}
