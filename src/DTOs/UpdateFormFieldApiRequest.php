<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\UpdateFormFieldApiRequestConditions;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UpdateFormFieldApiRequest extends DTO
{
    public UpdateFormFieldApiRequestConditions $conditions;

    #[Required]
    public string $fieldId;

    #[Required]
    public bool $isRequired;
}
