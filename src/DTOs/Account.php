<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class Account extends DTO
{
    public bool $enabled;

    public string $key;

    public string $name;

    public string $ownerKey;
}
