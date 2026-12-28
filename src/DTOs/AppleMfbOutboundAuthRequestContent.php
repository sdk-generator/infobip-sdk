<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Collections\AppleMfbOutboundAuthRequestContent\ImageArray;
use \InfobipSDK\DTOs\AppleMfbOutboundAuthRequestContent\{ReceivedMessage, ReplyMessage};
use \InfobipSDK\Enums\AppleMfbOutboundAppClipContentType;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundAuthRequestContent extends DTO
{
    #[Required]
    public AppleMfbOutboundAppClipContentType $type;

    public ImageArray $images;

    #[Required]
    public ReceivedMessage $receivedMessage;

    #[Pattern('')]
    public string $redirectUri;

    #[Required]
    public ReplyMessage $replyMessage;

    #[Pattern('^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}$')]
    public string $requestIdentifier;

    public Strings $scopes;

    public string $state;
}
