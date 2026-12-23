<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{LiveChatOutboundCarouselContentCards, Strings};
use \InfobipSDK\Enums\LiveChatOutboundContentType;
use \SDKRuntime\Attributes\Items;
use \SDKRuntime\Models\DTO;

final class LiveChatOutboundCarouselContent extends DTO
{
    public LiveChatOutboundContentType $type;

    #[Items(min: 2, max: 10)]
    public LiveChatOutboundCarouselContentCards $cards;

    public Strings $quickReplies;
}
