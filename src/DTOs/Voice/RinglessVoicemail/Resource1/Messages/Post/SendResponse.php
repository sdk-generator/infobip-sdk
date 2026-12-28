<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Voice\RinglessVoicemail\Resource1\Messages\Post;

use \InfobipSDK\Collections\RinglessVoicemailMessageStatusArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SendResponse extends DTO
{
    #[Required]
    public string $bulkId;

    #[Required]
    public RinglessVoicemailMessageStatusArray $messages;
}
