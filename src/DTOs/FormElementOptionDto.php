<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StringMap;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FormElementOptionDto extends DTO
{
    public StringMap $additionalConfiguration;

    #[Required]
    public string $name;

    #[Required]
    public string $value;
}
