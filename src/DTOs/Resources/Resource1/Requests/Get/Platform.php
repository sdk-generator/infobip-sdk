<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Resources\Resource1\Requests\Get;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Platform extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $applicationId;

    #[Length(min: 0, max: 255)]
    public string $entityId;
}
