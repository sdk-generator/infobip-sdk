<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\IntegrationType2IntegrationType;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class IntegrationType2 extends DTO
{
    #[RequestOnly]
    public IntegrationType2IntegrationType $integrationType;
}
