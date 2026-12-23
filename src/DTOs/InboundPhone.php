<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\InboundPhoneType;
use \SDKRuntime\Models\DTO;

final class InboundPhone extends DTO
{
    public string $phone;

    public InboundPhoneType $type;

    public string $waId;
}
