<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\AppleMfbOutboundListPickerContentImages;
use \InfobipSDK\Enums\AppleMfbOutboundMessageContentType;
use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundListPickerContent extends DTO
{
    public AppleMfbOutboundMessageContentType $type;

    public AppleMfbOutboundListPickerContentImages $images;

    public ListPicker $listPicker;

    public AppleMfbOutboundListPickerContentReceivedMessage $receivedMessage;

    public AppleMfbOutboundListPickerContentReplyMessage $replyMessage;

    #[Pattern('^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}$')]
    public string $requestIdentifier;
}
