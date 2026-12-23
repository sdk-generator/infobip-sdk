<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{AppleMfbOutboundAuthRequestContentImages, Strings};
use \InfobipSDK\DTOs\AppleMfbOutboundAuthRequestContent\{ReceivedMessage, ReplyMessage};
use \InfobipSDK\Enums\Type18;
use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundAuthRequestContent extends DTO
{
    public Type18 $type;

    public AppleMfbOutboundAuthRequestContentImages $images;

    public ReceivedMessage $receivedMessage;

    #[Pattern('')]
    public string $redirectUri;

    public ReplyMessage $replyMessage;

    #[Pattern('^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}$')]
    public string $requestIdentifier;

    public Strings $scopes;

    public string $state;
}
