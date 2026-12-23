<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14ListPickerSectionItems;
use \SDKRuntime\Attributes\{Format, Items, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14ListPickerSection extends DTO
{
    #[Required, Items(min: 1)]
    public N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14ListPickerSectionItems $items;

    public bool $multipleSelection;

    #[Format('int32'), Range(min: 0)]
    public int $order;

    #[Required, Length(min: 0, max: 200)]
    public string $title;
}
