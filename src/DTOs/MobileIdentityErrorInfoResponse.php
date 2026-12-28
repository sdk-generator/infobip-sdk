<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class MobileIdentityErrorInfoResponse extends DTO
{
    public string $description;

    public float $id;

    public string $name;
}
