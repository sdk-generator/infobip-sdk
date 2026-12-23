<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{
    AppleMfbInboundCustomInteractiveContentAttachments, AppleMfbInboundCustomInteractiveContentUrlData
};
use \InfobipSDK\Enums\AppleMfbInboundCustomInteractiveContentType;
use \SDKRuntime\Models\DTO;

final class AppleMfbInboundCustomInteractiveContent extends DTO
{
    public AppleMfbInboundCustomInteractiveContentType $type;

    public AppleMfbInboundCustomInteractiveContentAttachments $attachments;

    public Context2 $context;

    public string $sessionIdentifier;

    public AppleMfbInboundCustomInteractiveContentUrlData $urlData;
}
