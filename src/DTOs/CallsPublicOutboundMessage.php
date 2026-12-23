<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Models\DTO;

final class CallsPublicOutboundMessage extends DTO
{
    public stdClass $channel;

    #[Discriminator('type', ['DTMF_CODE_REQUEST' => CallsDtmfMessageContent::class, 'FILE' => CallsFileMessageContent::class, 'HANG_UP' => CallsHangUpMessageContent::class, 'TEXT' => CallsTextMessageContent::class])]
    public CallsDtmfMessageContent|CallsFileMessageContent|CallsHangUpMessageContent|CallsTextMessageContent $content;
}
