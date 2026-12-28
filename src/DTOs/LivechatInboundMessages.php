<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LivechatInboundMessageArray;
use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class LivechatInboundMessages extends DTO
{
    #[Required, Format('int32')]
    public int $messageCount;

    #[Required, Format('int32')]
    public int $pendingMessageCount;

    #[Required]
    public LivechatInboundMessageArray $results;
}
