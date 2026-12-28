<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AppleMfbInboundCustomInteractiveContent\AttachmentArray;
use \InfobipSDK\DTOs\AppleMfbInboundAuthContent\Context;
use \InfobipSDK\Enums\AppleMfbInboundAuthContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AppleMfbInboundTextContent extends DTO
{
    #[Required]
    public AppleMfbInboundAuthContentType $type;

    public AttachmentArray $attachments;

    #[Required]
    public Context $context;

    #[Required]
    public string $text;
}
