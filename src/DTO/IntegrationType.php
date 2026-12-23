<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\IntegrationType as IntegrationType2;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class IntegrationType extends DTO
{
    #[RequestOnly]
    public IntegrationType2 $integrationType;
}
