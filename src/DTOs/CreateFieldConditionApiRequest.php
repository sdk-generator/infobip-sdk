<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CreateFormConditionalFieldApiRequestArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CreateFieldConditionApiRequest extends DTO
{
    #[Required, Length(min: 1, max: 2147483647)]
    public CreateFormConditionalFieldApiRequestArray $conditionalFields;

    #[Required]
    public string $value;
}
