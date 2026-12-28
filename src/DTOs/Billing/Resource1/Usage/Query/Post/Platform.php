<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Billing\Resource1\Usage\Query\Post;

use \SDKRuntime\Models\DTO;

final class Platform extends DTO
{
    public string $applicationId;

    public string $entityId;
}
