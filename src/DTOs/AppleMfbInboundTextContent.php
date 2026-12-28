<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Webhooks\ReceiveMessagesAppleMfbIncomingMessages\Post\AttachmentArray;
use \InfobipSDK\DTOs\Webhooks\ReceiveMessagesAppleMfbIncomingMessages\Post\Context;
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
