<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Calls\Resource1\Conferences\ByConferenceId\Call\ByCallId\Put;

use \SDKRuntime\Models\DTO;

final class RingbackGeneration extends DTO
{
    public bool $enabled;
}
