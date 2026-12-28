<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Collections\Webhooks\ReceiveInboundLivechatMessages\Post\CardContentArray;
use \InfobipSDK\Enums\LiveChatOutboundContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class LiveChatOutboundCarouselContent extends DTO
{
    public LiveChatOutboundContentType $type;

    #[Required, Length(min: 2, max: 10)]
    public CardContentArray $cards;

    public Strings $quickReplies;
}
