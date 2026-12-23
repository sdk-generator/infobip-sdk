<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CouponTitleContentType;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class FreeCouponTitleContent extends DTO
{
    #[Required]
    public CouponTitleContentType $type;

    #[Length(min: 1, max: 7)]
    public string $couponTitleParameter;
}
