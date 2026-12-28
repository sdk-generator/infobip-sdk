<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{LiveChatCarouselCardArray, Strings};
use \InfobipSDK\Enums\LiveChatMessageContentType;
use \SDKRuntime\Models\DTO;

final class LiveChatCarouselMessageContent extends DTO
{
    public LiveChatMessageContentType $type;

    public LiveChatCarouselCardArray $cards;

    public Strings $quickReplies;
}
