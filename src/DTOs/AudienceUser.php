<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class AudienceUser extends DTO
{
    #[Length(min: 64, max: 64)]
    public string $email;

    #[Length(min: 64, max: 64)]
    public string $phone;
}
