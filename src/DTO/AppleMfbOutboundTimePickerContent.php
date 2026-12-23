<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\AppleMfbOutboundTimePickerContentImages;
use \InfobipSDK\Enums\AppleMfbOutboundMessageContentType;
use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundTimePickerContent extends DTO
{
    public AppleMfbOutboundMessageContentType $type;

    public Event $event;

    public AppleMfbOutboundTimePickerContentImages $images;

    public AppleMfbOutboundTimePickerContentReceivedMessage $receivedMessage;

    public AppleMfbOutboundTimePickerContentReplyMessage $replyMessage;

    #[Pattern('^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}$')]
    public string $requestIdentifier;
}
