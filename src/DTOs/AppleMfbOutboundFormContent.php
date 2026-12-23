<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AppleMfbOutboundFormContentImages;
use \InfobipSDK\DTOs\AppleMfbOutboundFormContent\{ReceivedMessage, ReplyMessage};
use \InfobipSDK\Enums\AppleMfbOutboundFormContentType;
use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundFormContent extends DTO
{
    public AppleMfbOutboundFormContentType $type;

    public FormData $data;

    public AppleMfbOutboundFormContentImages $images;

    public ReceivedMessage $receivedMessage;

    public ReplyMessage $replyMessage;

    #[Pattern('^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}$')]
    public string $requestIdentifier;
}
