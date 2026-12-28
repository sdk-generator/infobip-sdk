<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Subscriptions\Resource1\Security\Get;

use \stdClass;
use \InfobipSDK\Enums\CredentialsType;
use \SDKRuntime\Models\DTO;

final class SecurityResponse extends DTO
{
    public string $authId;

    public stdClass $credentials;

    public CredentialsType $type;
}
