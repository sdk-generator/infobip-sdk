<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class CreateSessionRequest extends DTO
{
    #[Required]
    public string $password;

    public bool $unsafe;

    #[Required]
    public string $username;
}
