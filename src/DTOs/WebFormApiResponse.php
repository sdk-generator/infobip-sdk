<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\ConversationChannel;
use \SDKRuntime\Models\DTO;

final class WebFormApiResponse extends DTO
{
    public ConversationChannel $channel;

    public string $createdAt;

    public string $destination;

    public bool $enabled;

    public string $id;

    public string $name;

    public Strings $tagIds;

    public string $updatedAt;

    public string $url;
}
