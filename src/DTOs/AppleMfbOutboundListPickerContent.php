<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AppleMfbOutboundListPickerContentImages;
use \InfobipSDK\DTOs\AppleMfbOutboundListPickerContent\{ReceivedMessage, ReplyMessage};
use \InfobipSDK\Enums\AppleMfbOutboundListPickerContentType;
use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundListPickerContent extends DTO
{
    public AppleMfbOutboundListPickerContentType $type;

    public AppleMfbOutboundListPickerContentImages $images;

    public ListPicker $listPicker;

    public ReceivedMessage $receivedMessage;

    public ReplyMessage $replyMessage;

    #[Pattern('^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}$')]
    public string $requestIdentifier;
}
