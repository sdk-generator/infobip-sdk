<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CouponTitleContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ShippingDiscountCouponTitleContent2 extends DTO
{
    #[Required]
    public CouponTitleContentType $type;
}
