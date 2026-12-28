<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\CallLink\Resource1\Links\Get;

use \InfobipSDK\Enums\CallLink\Resource1\Links\Get\DestinationType;
use \SDKRuntime\Models\DTO;

final class Destination extends DTO
{
    public DestinationType $type;
}
