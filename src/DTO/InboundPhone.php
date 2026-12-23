<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Type7;
use \SDKRuntime\Models\DTO;

final class InboundPhone extends DTO
{
    public string $phone;

    public Type7 $type;

    public string $waId;
}
