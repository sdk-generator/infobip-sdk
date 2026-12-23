<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\B1075107f5bba728f6a701eb8a72357dfcf0d9c4405dd06e85e56496153a8d2fGrantType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class B1075107f5bba728f6a701eb8a72357dfcf0d9c4405dd06e85e56496153a8d2fTokenRequest extends DTO
{
    #[Required]
    public string $client_id;

    #[Required]
    public string $client_secret;

    public string $code;

    #[Required]
    public B1075107f5bba728f6a701eb8a72357dfcf0d9c4405dd06e85e56496153a8d2fGrantType $grant_type;
}
