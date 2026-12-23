<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\InvokerType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Invoker extends DTO
{
    public string $id;

    public string $name;

    #[Required]
    public InvokerType $type;
}
