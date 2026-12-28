<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\InboundMessageLineOaInboundContentArray;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class LineOaInboundMessages extends DTO
{
    #[Format('int32')]
    public int $messageCount;

    #[Format('int32')]
    public int $pendingMessageCount;

    public InboundMessageLineOaInboundContentArray $results;
}
