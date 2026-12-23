<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11OmniChannel;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11OmniLog extends DTO
{
    #[ResponseOnly]
    public string $bulkId;

    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11OmniChannel $channel;

    #[ResponseOnly]
    public string $doneAt;

    #[ResponseOnly]
    public string $from;

    #[ResponseOnly]
    public string $mccMnc;

    #[ResponseOnly]
    public int $messageCount;

    #[ResponseOnly]
    public string $messageId;

    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11Price $price;

    #[ResponseOnly]
    public string $sentAt;

    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11Status $status;

    #[ResponseOnly]
    public string $text;

    #[ResponseOnly]
    public string $to;
}
