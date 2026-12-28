<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class UserData extends DTO
{
    #[Required]
    public string $encryptUserId;

    #[Required]
    public string $firstName;

    #[Required]
    public string $lastName;
}
