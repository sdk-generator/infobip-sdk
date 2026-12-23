<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class SipTrunkAuthentication extends DTO
{
    public SipTrunkInboundAuthentication $inbound;

    public SipTrunkOutboundAuthentication $outbound;
}
