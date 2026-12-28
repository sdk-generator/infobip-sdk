<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Instagram;

use \InfobipSDK\Collections\Instagram\MessageResponseMessageResponseDetailsArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ResponseEnvelopeMessageResponseMessageResponseDetails extends DTO
{
    public string $bulkId;

    #[Required]
    public MessageResponseMessageResponseDetailsArray $messages;
}
