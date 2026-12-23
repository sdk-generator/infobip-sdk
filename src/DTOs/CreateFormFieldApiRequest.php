<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CreateFormFieldApiRequestConditions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateFormFieldApiRequest extends DTO
{
    public CreateFormFieldApiRequestConditions $conditions;

    #[Required]
    public string $fieldId;

    public bool $isRequired;
}
