<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553UpdateOwnedNumberRequest extends DTO
{
    #[Required, Length(min: 1)]
    public string $applicationId;

    public string $entityId;
}
