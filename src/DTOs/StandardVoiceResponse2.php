<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\StandardVoiceResponse2Messages;
use \SDKRuntime\Models\DTO;

final class StandardVoiceResponse2 extends DTO
{
    public string $bulkId;

    public StandardVoiceResponse2Messages $messages;
}
