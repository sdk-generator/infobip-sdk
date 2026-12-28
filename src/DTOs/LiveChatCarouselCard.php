<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\LiveChatActionArray;
use \SDKRuntime\Models\DTO;

final class LiveChatCarouselCard extends DTO
{
    public LiveChatActionArray $actions;

    public string $image;

    public string $imageUrl;

    public string $title;
}
