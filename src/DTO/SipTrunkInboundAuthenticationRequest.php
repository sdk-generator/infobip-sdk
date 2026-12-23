<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class SipTrunkInboundAuthenticationRequest extends DTO
{
    public bool $digestAuthenticationEnabled;

    public string $headerValue;
}
