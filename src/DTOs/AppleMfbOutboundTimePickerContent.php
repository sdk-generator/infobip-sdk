<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AppleMfbOutboundTimePickerContentImages;
use \InfobipSDK\DTOs\AppleMfbOutboundTimePickerContent\{ReceivedMessage, ReplyMessage};
use \InfobipSDK\Enums\AppleMfbOutboundTimePickerContentType;
use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundTimePickerContent extends DTO
{
    public AppleMfbOutboundTimePickerContentType $type;

    public Event $event;

    public AppleMfbOutboundTimePickerContentImages $images;

    public ReceivedMessage $receivedMessage;

    public ReplyMessage $replyMessage;

    #[Pattern('^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}$')]
    public string $requestIdentifier;
}
