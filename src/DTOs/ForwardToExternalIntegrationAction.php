<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{ExternalIntegrationType, MoActionType};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ForwardToExternalIntegrationAction extends DTO
{
    public string $description;

    public MoActionType $type;

    #[Required]
    public ExternalIntegrationType $integrationType;
}
