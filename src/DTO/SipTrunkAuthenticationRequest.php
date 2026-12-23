<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class SipTrunkAuthenticationRequest extends DTO
{
    public SipTrunkInboundAuthenticationRequest $inbound;

    public SipTrunkOutboundAuthentication $outbound;
}
