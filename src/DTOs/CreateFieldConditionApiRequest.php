<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CreateFieldConditionApiRequestConditionalFields;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class CreateFieldConditionApiRequest extends DTO
{
    #[Required, Items(min: 1, max: 2147483647)]
    public CreateFieldConditionApiRequestConditionalFields $conditionalFields;

    #[Required]
    public string $value;
}
