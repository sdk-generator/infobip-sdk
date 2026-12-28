<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Tts;

use \InfobipSDK\Collections\StandardVoiceResponse\ResponseDetailsArray;
use \SDKRuntime\Models\DTO;

final class StandardVoiceResponse extends DTO
{
    public string $bulkId;

    public ResponseDetailsArray $messages;
}
