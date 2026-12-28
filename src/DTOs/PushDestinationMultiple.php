<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PushDestinationMultiple\{AndModel, OrModel};
use \InfobipSDK\Enums\PushDestinationType;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class PushDestinationMultiple extends DTO
{
    #[Required]
    public PushDestinationType $type;

    #[Wire('$and')]
    public AndModel $And;

    #[Wire('$or')]
    public OrModel $Or;

    public bool $targetOnlyPrimaryDevices;
}
