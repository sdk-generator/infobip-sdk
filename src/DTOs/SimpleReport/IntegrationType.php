<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\SimpleReport;

use \InfobipSDK\Enums\SimpleReport\IntegrationTypeIntegrationType;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class IntegrationType extends DTO
{
    #[RequestOnly]
    public IntegrationTypeIntegrationType $integrationType;
}
