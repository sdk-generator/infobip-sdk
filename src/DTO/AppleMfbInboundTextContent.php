<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\AppleMfbInboundTextContentAttachments;
use \InfobipSDK\Enums\AppleMfbInboundMessageContentType;
use \SDKRuntime\Models\DTO;

final class AppleMfbInboundTextContent extends DTO
{
    public AppleMfbInboundMessageContentType $type;

    public AppleMfbInboundTextContentAttachments $attachments;

    public Context2 $context;

    public string $text;
}
