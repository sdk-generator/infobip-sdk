<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Voice\Ivr\Resource1\Messages\Post;

use \InfobipSDK\Collections\VoiceResponseDetailsArray;
use \SDKRuntime\Models\DTO;

final class StandardVoiceResponse extends DTO
{
    public string $bulkId;

    public VoiceResponseDetailsArray $messages;
}
