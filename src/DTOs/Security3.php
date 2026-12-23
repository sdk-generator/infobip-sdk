<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \InfobipSDK\Enums\CredentialsType;
use \SDKRuntime\Models\DTO;

final class Security3 extends DTO
{
    public stdClass $credentials;

    public CredentialsType $type;
}
