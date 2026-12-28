<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\KakaoBrandMessages\Resource1\Templates\Post;

use \InfobipSDK\Enums\CouponTitleContentType;
use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class PriceDiscountCouponTitleContent extends DTO
{
    #[Required]
    public CouponTitleContentType $type;

    #[Required, Format('int32'), Range(min: 1, max: 99999999)]
    public int $couponTitle;
}
