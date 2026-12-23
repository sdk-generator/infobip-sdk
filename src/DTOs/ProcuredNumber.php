<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class ProcuredNumber extends DTO
{
    #[Required]
    public string $number;

    public string $numberKey;

    #[Wire('status')]
    public const string STATUS = 'SUCCESS';
}
