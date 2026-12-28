<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\NumbersArray;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class DialToMany extends DTO
{
    #[Format('int32')]
    public int $actionId;

    #[Required]
    public NumbersArray $dialToMany;

    #[Required]
    public DialToManyOptions $options;
}
