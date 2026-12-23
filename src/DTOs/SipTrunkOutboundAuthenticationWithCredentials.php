<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class SipTrunkOutboundAuthenticationWithCredentials extends DTO
{
    public string $digestPassword;

    public string $digestUsername;

    public string $fqdn;
}
