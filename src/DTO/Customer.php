<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class Customer extends DTO
{
    public string $id;

    public string $name;

    public string $personId;
}
