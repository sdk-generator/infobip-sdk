<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\WebhookPayload;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AttachmentInfo extends DTO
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
