<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\AuthenticationType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AuthenticationData extends DTO
{
    #[Required]
    public AuthenticationType $authenticationType;

    public int $personId;

    public string $value;
}
