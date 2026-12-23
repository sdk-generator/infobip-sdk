<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{AppleMfbOutboundAuthRequestContentImages, Strings};
use \InfobipSDK\Enums\AppleMfbOutboundMessageContentType;
use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class AppleMfbOutboundAuthRequestContent extends DTO
{
    public AppleMfbOutboundMessageContentType $type;

    public AppleMfbOutboundAuthRequestContentImages $images;

    public AppleMfbOutboundAuthRequestContentReceivedMessage $receivedMessage;

    #[Pattern('')]
    public string $redirectUri;

    public AppleMfbOutboundAuthRequestContentReplyMessage $replyMessage;

    #[Pattern('^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}$')]
    public string $requestIdentifier;

    public Strings $scopes;

    public string $state;
}
