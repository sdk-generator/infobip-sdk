<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    AppleMfbInboundCustomInteractiveContentAttachments, AppleMfbInboundCustomInteractiveContentUrlData
};
use \InfobipSDK\Enums\AppleMfbInboundMessageContentType;
use \SDKRuntime\Models\DTO;

final class AppleMfbInboundCustomInteractiveContent extends DTO
{
    public AppleMfbInboundMessageContentType $type;

    public AppleMfbInboundCustomInteractiveContentAttachments $attachments;

    public Context2 $context;

    public string $sessionIdentifier;

    public AppleMfbInboundCustomInteractiveContentUrlData $urlData;
}
