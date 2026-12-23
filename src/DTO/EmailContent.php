<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\AddressType;
use \SDKRuntime\Models\DTO;

final class EmailContent extends DTO
{
    public string $email;

    public AddressType $type;
}
