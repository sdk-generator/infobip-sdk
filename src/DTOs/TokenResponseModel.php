<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class TokenResponseModel extends DTO
{
    public string $expirationTime;

    public string $token;
}
