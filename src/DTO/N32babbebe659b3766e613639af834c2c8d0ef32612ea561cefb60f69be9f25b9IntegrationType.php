<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\IntegrationType;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class N32babbebe659b3766e613639af834c2c8d0ef32612ea561cefb60f69be9f25b9IntegrationType extends DTO
{
    #[RequestOnly]
    public IntegrationType $integrationType;
}
