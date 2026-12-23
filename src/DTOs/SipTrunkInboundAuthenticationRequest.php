<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SipTrunkInboundAuthenticationRequest extends DTO
{
    public bool $digestAuthenticationEnabled;

    public string $headerValue;
}
