<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Subscriptions\Resource1\Profiles\Post;

use \stdClass;
use \InfobipSDK\Enums\CredentialsType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class SecurityRequest extends DTO
{
    #[Required, Length(min: 1, max: 255)]
    public string $authId;

    public stdClass $credentials;

    public CredentialsType $type;
}
