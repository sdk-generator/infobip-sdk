<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \InfobipSDK\Enums\{Channel5, ContentType2};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateMessageApiRequest extends DTO
{
    #[Required]
    public Channel5 $channel;

    #[Required]
    public stdClass $content;

    #[Required]
    public ContentType2 $contentType;

    #[Required]
    public string $from;

    public string $replyToMessageId;

    #[Required]
    public string $to;
}
