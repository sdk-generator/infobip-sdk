<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\AppleMfbOutboundFormContentImages;
use \InfobipSDK\Enums\AppleMfbOutboundMessageContentType;
use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundFormContent extends DTO
{
    public AppleMfbOutboundMessageContentType $type;

    public FormData $data;

    public AppleMfbOutboundFormContentImages $images;

    public AppleMfbOutboundFormContentReceivedMessage $receivedMessage;

    public AppleMfbOutboundFormContentReplyMessage $replyMessage;

    #[Pattern('^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}$')]
    public string $requestIdentifier;
}
