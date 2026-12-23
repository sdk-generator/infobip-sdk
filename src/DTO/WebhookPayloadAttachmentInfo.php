<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class WebhookPayloadAttachmentInfo extends DTO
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
