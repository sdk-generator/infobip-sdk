<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\MessagesApi\Resource1\Events\Post;

use \InfobipSDK\Collections\MessagesApi\Resource1\Events\Post\MessageResponseMessageResponseDetailsArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class ResponseEnvelopeMessageResponseMessageResponseDetails extends DTO
{
    public string $bulkId;

    #[Required, Length(min: 1)]
    public MessageResponseMessageResponseDetailsArray $messages;
}
