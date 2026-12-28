<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\OttReportResponse;

use \InfobipSDK\Enums\OttReportResponse\IntegrationTypeIntegrationType;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class IntegrationType extends DTO
{
    #[RequestOnly]
    public IntegrationTypeIntegrationType $integrationType;
}
