<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TrustedNumberCheckResponse extends DTO
{
    #[Required]
    public bool $trusted;
}
