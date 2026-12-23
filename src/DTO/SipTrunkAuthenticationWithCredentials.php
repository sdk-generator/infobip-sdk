<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class SipTrunkAuthenticationWithCredentials extends DTO
{
    public SipTrunkInboundAuthenticationWithCredentials $inbound;

    public SipTrunkOutboundAuthenticationWithCredentials $outbound;
}
