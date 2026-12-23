<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{PushDestinationMultipleAnd, PushDestinationMultipleOr};
use \InfobipSDK\Enums\PushDestinationType;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class PushDestinationMultiple extends DTO
{
    #[Required]
    public PushDestinationType $type;

    #[Wire('$and')]
    public PushDestinationMultipleAnd $And;

    #[Wire('$or')]
    public PushDestinationMultipleOr $Or;

    public bool $targetOnlyPrimaryDevices;
}
