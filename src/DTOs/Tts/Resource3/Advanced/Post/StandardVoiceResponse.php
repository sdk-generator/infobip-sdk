<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Tts\Resource3\Advanced\Post;

use \InfobipSDK\Collections\Tts\Resource3\Advanced\Post\ResponseDetailsArray;
use \SDKRuntime\Models\DTO;

final class StandardVoiceResponse extends DTO
{
    public string $bulkId;

    public ResponseDetailsArray $messages;
}
