<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveOmniFailoverInboundMessages\Post\SimpleReport;

use \InfobipSDK\Enums\Webhooks\ReceiveOmniFailoverInboundMessages\Post\SimpleReport\IntegrationTypeIntegrationType;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class IntegrationType extends DTO
{
    #[RequestOnly]
    public IntegrationTypeIntegrationType $integrationType;
}
