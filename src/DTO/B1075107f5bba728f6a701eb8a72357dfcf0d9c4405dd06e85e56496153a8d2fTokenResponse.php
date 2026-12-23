<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class B1075107f5bba728f6a701eb8a72357dfcf0d9c4405dd06e85e56496153a8d2fTokenResponse extends DTO
{
    public string $access_token;

    #[Format('int32')]
    public int $expires_in;

    public string $token_type;
}
