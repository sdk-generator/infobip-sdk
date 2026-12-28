<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Subscriptions\Resource1\Profiles\Post;

use \InfobipSDK\DTOs\Subscriptions\Resource1\Profiles\Get\IdOnlySecurityResponse;
use \SDKRuntime\Models\DTO;

final class IdOnlyProfileResponse extends DTO
{
    public string $profileId;

    public IdOnlySecurityResponse $security;
}
