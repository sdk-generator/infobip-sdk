<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\AddNewCallRequest;

use \SDKRuntime\Models\DTO;

final class RingbackGeneration extends DTO
{
    public bool $enabled;
}
