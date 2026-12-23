<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundResponseResults;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundResponse extends DTO
{
    #[Format('int32')]
    public int $messageCount;

    #[Format('int32')]
    public int $pendingMessageCount;

    public N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5ZaloInboundResponseResults $results;
}
