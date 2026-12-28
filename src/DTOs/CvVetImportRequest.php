<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\VettingProvider;
use \SDKRuntime\Attributes\{Pattern, Required};
use \SDKRuntime\Models\DTO;

final class CvVetImportRequest extends DTO
{
    #[Required]
    public VettingProvider $type;

    #[Required, Pattern('^cv(\\|[^|]+){5}$')]
    public string $authorizationToken;
}
