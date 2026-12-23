<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\CouponTitleContentType;
use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class PercentageDiscountCouponTitleContent extends DTO
{
    #[Required]
    public CouponTitleContentType $type;

    #[Format('int32'), Range(min: 1, max: 100)]
    public int $couponTitleParameter;
}
