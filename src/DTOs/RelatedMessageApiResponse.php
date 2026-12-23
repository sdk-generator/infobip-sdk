<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \InfobipSDK\Enums\{ContentType2, MessageChannel, MessageDirection};
use \SDKRuntime\Models\DTO;

final class RelatedMessageApiResponse extends DTO
{
    public string $authorName;

    public MessageChannel $channel;

    public stdClass $content;

    public ContentType2 $contentType;

    public string $conversationId;

    public string $createdAt;

    public MessageDirection $direction;

    public string $id;
}
