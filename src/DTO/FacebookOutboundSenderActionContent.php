<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{FacebookOutboundContentType, SenderAction};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FacebookOutboundSenderActionContent extends DTO
{
    #[Required]
    public FacebookOutboundContentType $type;

    public SenderAction $senderAction;
}
