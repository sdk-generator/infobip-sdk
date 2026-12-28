<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\KakaoChingu\Resource1\Logs\Get;

use \InfobipSDK\Enums\CouponTitleContentType;
use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class PercentageDiscountCouponTitleContent extends DTO
{
    #[Required]
    public CouponTitleContentType $type;

    #[Required, Format('int32'), Range(min: 1, max: 100)]
    public int $couponTitleParameter;
}
