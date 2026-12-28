<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\RcsOutboundProviderTemplateContent;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Parameter extends DTO
{
    #[Required, Length(min: 1)]
    public string $name;

    #[Required]
    public string $value;
}
