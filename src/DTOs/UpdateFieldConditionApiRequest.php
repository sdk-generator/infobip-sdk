<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\UpdateFieldConditionApiRequestConditionalFields;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class UpdateFieldConditionApiRequest extends DTO
{
    #[Required, Items(min: 1, max: 2147483647)]
    public UpdateFieldConditionApiRequestConditionalFields $conditionalFields;

    public string $id;

    #[Required]
    public string $value;
}
