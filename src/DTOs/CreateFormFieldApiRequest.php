<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CreateFieldConditionApiRequestArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateFormFieldApiRequest extends DTO
{
    public CreateFieldConditionApiRequestArray $conditions;

    #[Required]
    public string $fieldId;

    public bool $isRequired;
}
