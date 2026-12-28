<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\GeneralTemplateCoupon;

use \InfobipSDK\Enums\CouponTitleContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ShippingDiscountCouponTitleContent extends DTO
{
    #[Required]
    public CouponTitleContentType $type;
}
