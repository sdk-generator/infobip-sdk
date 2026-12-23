<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushDestinationMultipleAnd,
    Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushDestinationMultipleOr
};
use \InfobipSDK\Enums\Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushDestinationType;
use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushDestinationMultiple extends DTO
{
    #[Required]
    public Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushDestinationType $type;

    #[Wire('$and')]
    public Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushDestinationMultipleAnd $And;

    #[Wire('$or')]
    public Be899aa87631e28acaf5aa6d4ae5df630595a5bf087810b506602819a5d8b742PushDestinationMultipleOr $Or;

    public bool $targetOnlyPrimaryDevices;
}
