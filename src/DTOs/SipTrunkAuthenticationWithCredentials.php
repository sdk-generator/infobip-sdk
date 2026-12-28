<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SipTrunkAuthenticationWithCredentials extends DTO
{
    public SipTrunkInboundAuthenticationWithCredentials $inbound;

    public SipTrunkOutboundAuthenticationWithCredentials $outbound;
}
