<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SetVariable extends DTO
{
    #[Required]
    public string $setVariable;

    #[Required]
    public string $value;
}
