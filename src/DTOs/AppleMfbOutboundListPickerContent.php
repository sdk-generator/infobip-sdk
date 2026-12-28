<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AppleMfbOutboundAuthRequestContent\ImageArray;
use \InfobipSDK\DTOs\AppleMfbOutboundListPickerContent\{ReceivedMessage, ReplyMessage};
use \InfobipSDK\Enums\AppleMfbOutboundAppClipContentType;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundListPickerContent extends DTO
{
    #[Required]
    public AppleMfbOutboundAppClipContentType $type;

    public ImageArray $images;

    #[Required]
    public ListPicker $listPicker;

    #[Required]
    public ReceivedMessage $receivedMessage;

    #[Required]
    public ReplyMessage $replyMessage;

    #[Pattern('^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}$')]
    public string $requestIdentifier;
}
