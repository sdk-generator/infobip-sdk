<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiIncomingMessageResponseResults;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class MessagesApiIncomingMessageResponse extends DTO
{
    #[Format('int32')]
    public int $messageCount;

    #[Format('int32')]
    public int $pendingMessageCount;

    #[Required]
    public MessagesApiIncomingMessageResponseResults $results;
}
