<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class TokenResponse extends DTO
{
    public string $access_token;

    #[Format('int32')]
    public int $expires_in;

    public string $token_type;
}
