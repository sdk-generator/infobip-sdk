<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \InfobipSDK\Enums\{MessageChannel, MessageDirection};
use \InfobipSDK\Enums\Ccaas\Resource1\Conversations\ByConversationId\Messages\Get\ContentType;
use \SDKRuntime\Models\DTO;

final class RelatedMessageApiResponse extends DTO
{
    public string $authorName;

    public MessageChannel $channel;

    public stdClass $content;

    public ContentType $contentType;

    public string $conversationId;

    public string $createdAt;

    public MessageDirection $direction;

    public string $id;
}
