<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AppleMfbInboundTextContentAttachments;
use \InfobipSDK\Enums\AppleMfbInboundTextContentType;
use \SDKRuntime\Models\DTO;

final class AppleMfbInboundTextContent extends DTO
{
    public AppleMfbInboundTextContentType $type;

    public AppleMfbInboundTextContentAttachments $attachments;

    public Context2 $context;

    public string $text;
}
