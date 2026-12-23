<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14AppleMfbOutboundFormContentImages;
use \InfobipSDK\Enums\N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14AppleMfbOutboundMessageContentType;
use \SDKRuntime\Attributes\Pattern;
use \SDKRuntime\Models\DTO;

final class N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14AppleMfbOutboundFormContent extends DTO
{
    public N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14AppleMfbOutboundMessageContentType $type;

    public N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14FormData $data;

    public N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14AppleMfbOutboundFormContentImages $images;

    public N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14AppleMfbOutboundFormContentReceivedMessage $receivedMessage;

    public N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14AppleMfbOutboundFormContentReplyMessage $replyMessage;

    #[Pattern('^[0-9a-fA-F]{8}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{4}-[0-9a-fA-F]{12}$')]
    public string $requestIdentifier;
}
