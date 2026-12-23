<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\LiveChatCarouselCardActions;
use \SDKRuntime\Models\DTO;

final class LiveChatCarouselCard extends DTO
{
    public LiveChatCarouselCardActions $actions;

    public string $image;

    public string $imageUrl;

    public string $title;
}
