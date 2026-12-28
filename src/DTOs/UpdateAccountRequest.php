<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class UpdateAccountRequest extends DTO
{
    public bool $enabled;

    public string $name;
}
