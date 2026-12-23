<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\UtilityHeaderComponentParameters;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UtilityHeaderComponent extends DTO
{
    #[Required]
    public UtilityHeaderComponentParameters $parameters;
}
