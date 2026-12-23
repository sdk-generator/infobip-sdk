<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class SipTrunkInboundAuthenticationWithCredentials extends DTO
{
    public bool $digestAuthenticationEnabled;

    public string $digestPassword;

    public string $digestUsername;

    public string $headerValue;
}
