<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14MultiSelectSelectionInboundContentItems;
use \InfobipSDK\Enums\N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14FormSelectionInboundContentType;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14MultiSelectSelectionInboundContent extends DTO
{
    #[Required]
    public N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14FormSelectionInboundContentType $type;

    #[Items(min: 1, max: 2147483647)]
    public N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14MultiSelectSelectionInboundContentItems $items;

    #[Length(min: 0, max: 20)]
    public string $pageIdentifier;

    #[Length(min: 1)]
    public string $subtitle;
}
