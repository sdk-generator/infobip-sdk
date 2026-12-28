<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Instagram\Resource1\Messages\Post;

use \InfobipSDK\Collections\Instagram\Resource1\Messages\Post\MessageResponseMessageResponseDetailsArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseEnvelopeMessageResponseMessageResponseDetails extends DTO
{
    public string $bulkId;

    #[Required]
    public MessageResponseMessageResponseDetailsArray $messages;
}
