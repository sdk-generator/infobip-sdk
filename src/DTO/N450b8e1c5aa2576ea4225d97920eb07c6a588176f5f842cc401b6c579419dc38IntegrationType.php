<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\IntegrationType2;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class N450b8e1c5aa2576ea4225d97920eb07c6a588176f5f842cc401b6c579419dc38IntegrationType extends DTO
{
    #[RequestOnly]
    public IntegrationType2 $integrationType;
}
