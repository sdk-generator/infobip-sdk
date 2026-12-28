<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AppleMfbInboundCustomInteractiveContent\{AttachmentArray, ParameterArray};
use \InfobipSDK\DTOs\AppleMfbInboundAuthContent\Context;
use \InfobipSDK\Enums\AppleMfbInboundAuthContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AppleMfbInboundCustomInteractiveContent extends DTO
{
    #[Required]
    public AppleMfbInboundAuthContentType $type;

    #[Required]
    public AttachmentArray $attachments;

    #[Required]
    public Context $context;

    #[Required]
    public string $sessionIdentifier;

    #[Required]
    public ParameterArray $urlData;
}
