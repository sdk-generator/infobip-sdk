<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\DestinationType;
use \SDKRuntime\Models\DTO;

final class Destination6 extends DTO
{
    public DestinationType $type;
}
