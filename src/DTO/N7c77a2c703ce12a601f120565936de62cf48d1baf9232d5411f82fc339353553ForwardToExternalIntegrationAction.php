<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553ExternalIntegrationType,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553MoActionType
};
use \SDKRuntime\Models\DTO;

final class N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553ForwardToExternalIntegrationAction extends DTO
{
    public string $description;

    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553MoActionType $type;

    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553ExternalIntegrationType $integrationType;
}
