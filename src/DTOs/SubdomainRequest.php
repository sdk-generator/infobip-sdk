<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class SubdomainRequest extends DTO
{
    #[Pattern('^[A-Za-z0-9](?:[A-Za-z0-9\\-]{0,61}[A-Za-z0-9])?$')]
    public string $name;
}
