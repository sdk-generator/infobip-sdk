<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \stdClass;
use \InfobipSDK\Enums\{Channel4, ContentType2};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateMessageApiRequest extends DTO
{
    #[Required]
    public Channel4 $channel;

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
