<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class TemplateCopyCodeButtonContent extends DTO
{
    #[Required]
    public string $type;

    #[Required, Pattern('^[a-z0-9A-Z]*$'), Length(min: 1, max: 20)]
    public string $parameter;
}
