<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class CreateRcsTestNumberApiRequest extends DTO
{
    public bool $primary;

    #[Required, Pattern('^\\+?[1-9]\\d{1,14}$')]
    public string $testNumber;
}
