<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \stdClass;
use \InfobipSDK\Enums\{CallDirection, ContentType2, MessageChannel};
use \SDKRuntime\Models\DTO;

final class RelatedMessageApiResponse extends DTO
{
    public string $authorName;

    public MessageChannel $channel;

    public stdClass $content;

    public ContentType2 $contentType;

    public string $conversationId;

    public string $createdAt;

    public CallDirection $direction;

    public string $id;
}
