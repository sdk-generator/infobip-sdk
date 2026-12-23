<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{LiveChatCarouselMessageContentCards, Strings};
use \InfobipSDK\Enums\LiveChatMessageContentType;
use \SDKRuntime\Models\DTO;

final class LiveChatCarouselMessageContent extends DTO
{
    public LiveChatMessageContentType $type;

    public LiveChatCarouselMessageContentCards $cards;

    public Strings $quickReplies;
}
