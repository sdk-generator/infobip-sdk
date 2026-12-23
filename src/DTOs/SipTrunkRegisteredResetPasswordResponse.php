<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\PegasusSipTrunkType;
use \SDKRuntime\Models\DTO;

final class SipTrunkRegisteredResetPasswordResponse extends DTO
{
    public PegasusSipTrunkType $type;

    public string $password;

    public string $username;
}
