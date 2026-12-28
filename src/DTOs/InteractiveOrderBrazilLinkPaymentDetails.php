<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class InteractiveOrderBrazilLinkPaymentDetails extends DTO
{
    #[Required]
    public string $type;

    #[Required, Pattern('[A-Za-z0-9\\-_.]{1,35}'), Length(min: 1)]
    public string $id;

    #[Required, Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 1)]
    public string $paymentLink;
}
