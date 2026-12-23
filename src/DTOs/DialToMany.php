<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DialToManyDialToMany;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class DialToMany extends DTO
{
    #[Format('int32')]
    public int $actionId;

    #[Required]
    public DialToManyDialToMany $dialToMany;

    #[Required]
    public DialToManyOptions $options;
}
