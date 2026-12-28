<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\UpdateFormConditionalFieldApiRequestArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class UpdateFieldConditionApiRequest extends DTO
{
    #[Required, Length(min: 1, max: 2147483647)]
    public UpdateFormConditionalFieldApiRequestArray $conditionalFields;

    public string $id;

    #[Required]
    public string $value;
}
