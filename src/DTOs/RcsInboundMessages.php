<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsInboundMessagesResults;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class RcsInboundMessages extends DTO
{
    #[Required, Format('int32')]
    public int $messageCount;

    #[Required, Format('int32')]
    public int $pendingMessageCount;

    #[Required]
    public RcsInboundMessagesResults $results;
}
