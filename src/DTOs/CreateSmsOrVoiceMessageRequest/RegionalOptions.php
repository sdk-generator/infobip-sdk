<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\CreateSmsOrVoiceMessageRequest;

use \SDKRuntime\Models\DTO;

final class RegionalOptions extends DTO
{
    public IndiaDltOptions $indiaDlt;
}
