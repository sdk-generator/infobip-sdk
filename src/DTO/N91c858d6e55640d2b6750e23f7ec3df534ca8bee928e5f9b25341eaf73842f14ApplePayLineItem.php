<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Type10;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class N91c858d6e55640d2b6750e23f7ec3df534ca8bee928e5f9b25341eaf73842f14ApplePayLineItem extends DTO
{
    #[Required, Pattern('^-?[0-9]+(\\.[0-9][0-9])?$'), Length(min: 1)]
    public string $amount;

    #[Required, Length(min: 0, max: 200)]
    public string $label;

    #[Pattern('^(final|pending)$')]
    public Type10 $type;
}
