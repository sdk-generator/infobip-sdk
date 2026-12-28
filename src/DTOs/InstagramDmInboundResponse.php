<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\InboundMessageInstagramDmInboundContentArray;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class InstagramDmInboundResponse extends DTO
{
    #[Format('int32')]
    public int $messageCount;

    #[Format('int32')]
    public int $pendingMessageCount;

    public InboundMessageInstagramDmInboundContentArray $results;
}
