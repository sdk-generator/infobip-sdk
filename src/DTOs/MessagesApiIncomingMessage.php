<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiIncomingMessageResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessagesApiIncomingMessage extends DTO
{
    #[Required]
    public MessagesApiIncomingMessageResults $results;
}
