<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \InfobipSDK\Enums\CreateMessageApiRequestChannel;
use \InfobipSDK\Enums\Ccaas\Resource1\Conversations\ByConversationId\Messages\Get\ContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateMessageApiRequest extends DTO
{
    #[Required]
    public CreateMessageApiRequestChannel $channel;

    #[Required]
    public stdClass $content;

    #[Required]
    public ContentType $contentType;

    #[Required]
    public string $from;

    public string $replyToMessageId;

    #[Required]
    public string $to;
}
