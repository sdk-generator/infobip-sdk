<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\IntegrationType2 as IntegrationType22;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class IntegrationType2 extends DTO
{
    #[RequestOnly]
    public IntegrationType22 $integrationType;
}
