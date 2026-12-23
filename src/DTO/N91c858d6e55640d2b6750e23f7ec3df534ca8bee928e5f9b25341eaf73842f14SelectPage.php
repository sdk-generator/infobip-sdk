<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14SelectPageItems;
use \InfobipSDK\Enums\N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMoEventFormSelectionType;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14SelectPage extends DTO
{
    #[Required]
    public N899caf445aab842b03fe1d74e4afd7097f0161dae66538ffa05bba2f153d708fMessagesApiMoEventFormSelectionType $type;

    #[Items(min: 1)]
    public N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14SelectPageItems $items;

    public bool $multipleSelection;

    #[Length(min: 0, max: 20)]
    public string $nextPageIdentifier;

    #[Length(min: 0, max: 20)]
    public string $pageIdentifier;

    public bool $submitForm;

    #[Length(min: 0, max: 200)]
    public string $subtitle;

    #[Length(min: 0, max: 200)]
    public string $title;
}
