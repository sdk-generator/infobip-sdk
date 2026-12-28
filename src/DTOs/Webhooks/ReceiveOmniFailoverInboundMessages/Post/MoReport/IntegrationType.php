<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Webhooks\ReceiveOmniFailoverInboundMessages\Post\MoReport;

use \InfobipSDK\Enums\Webhooks\ReceiveOmniFailoverInboundMessages\Post\MoReport\IntegrationTypeIntegrationType;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class IntegrationType extends DTO
{
    #[RequestOnly]
    public IntegrationTypeIntegrationType $integrationType;
}
