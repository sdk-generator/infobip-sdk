<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\PhoneType;
use \SDKRuntime\Models\DTO;

final class InboundPhone extends DTO
{
    public string $phone;

    public PhoneType $type;

    public string $waId;
}
