<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Messenger\Resource1\Messages\Post;

use \InfobipSDK\Collections\Messenger\Resource1\Messages\Post\MessageResponseMessageResponseDetailsArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ResponseEnvelopeMessageResponseMessageResponseDetails extends DTO
{
    public string $bulkId;

    #[Required, Length(min: 1)]
    public MessageResponseMessageResponseDetailsArray $messages;
}
