<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11OmniChannel;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11DeliveryReport extends DTO
{
    public string $bulkId;

    public string $callbackData;

    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11OmniChannel $channel;

    public N8a2ea8872469b182f7474a94d4bf931da42a6e2a1d1ba07898b1bc7dcdc85cd2Contact $contact;

    public string $doneAt;

    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11Error $error;

    public string $mccMnc;

    #[Format('int32')]
    public int $messageCount;

    public string $messageId;

    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11Price $price;

    public string $sentAt;

    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11Status $status;

    public string $to;
}
