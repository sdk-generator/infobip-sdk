<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\UtilityTextParameterArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UtilityBodyComponent extends DTO
{
    #[Required]
    public UtilityTextParameterArray $parameters;
}
