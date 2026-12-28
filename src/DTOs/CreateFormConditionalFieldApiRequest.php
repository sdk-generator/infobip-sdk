<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateFormConditionalFieldApiRequest extends DTO
{
    #[Required]
    public string $fieldId;

    public bool $isRequired;
}
