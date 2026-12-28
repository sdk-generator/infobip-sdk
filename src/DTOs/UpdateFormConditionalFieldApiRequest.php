<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UpdateFormConditionalFieldApiRequest extends DTO
{
    #[Required]
    public string $fieldId;

    #[Required]
    public bool $isRequired;
}
