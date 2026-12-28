<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\VettingProvider;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class AegisVetImportRequest extends DTO
{
    #[Required]
    public VettingProvider $type;

    #[Required, Length(min: 1)]
    public string $externalVetId;

    #[Required, Length(min: 1)]
    public string $vettingToken;
}
