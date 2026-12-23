<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N61cea6785aa06882a92b0d6cc8c922ce1d44b92bfbdfd6cde0df0f73fb2499d6WebhookPayloadAttachmentInfo extends DTO
{
    #[Required]
    public string $contentId;

    #[Required]
    public string $contentType;

    #[Required]
    public string $filename;

    #[Required]
    public string $name;
}
