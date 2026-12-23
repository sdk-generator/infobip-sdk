<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UpdateRcsTestNumberPrimaryApiRequest extends DTO
{
    #[Required]
    public bool $primary;
}
