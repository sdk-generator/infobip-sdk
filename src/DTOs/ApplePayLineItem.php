<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ApplePayLineItemType;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ApplePayLineItem extends DTO
{
    #[Required, Pattern('^-?[0-9]+(\\.[0-9][0-9])?$'), Length(min: 1)]
    public string $amount;

    #[Required, Length(min: 0, max: 200)]
    public string $label;

    #[Pattern('^(final|pending)$')]
    public ApplePayLineItemType $type;
}
