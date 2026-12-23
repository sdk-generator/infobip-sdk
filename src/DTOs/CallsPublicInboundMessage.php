<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Models\DTO;

final class CallsPublicInboundMessage extends DTO
{
    public stdClass $channel;

    #[Discriminator('type', ['DTMF_CODE_RESPONSE' => CallsDtmfInboundMessageContent::class, 'HANG_UP' => CallsHangUpInboundMessageContent::class, 'START_CALL' => CallsStartCallInboundMessageContent::class, 'TEXT' => CallsTextInboundMessageContent::class])]
    public CallsDtmfInboundMessageContent|CallsHangUpInboundMessageContent|CallsStartCallInboundMessageContent|CallsTextInboundMessageContent $content;
}
