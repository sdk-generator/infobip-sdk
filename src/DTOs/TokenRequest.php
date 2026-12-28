<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\GrantType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TokenRequest extends DTO
{
    #[Required]
    public string $client_id;

    #[Required]
    public string $client_secret;

    public string $code;

    #[Required]
    public GrantType $grant_type;
}
