<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\KakaoBrandMessages\Resource1\Templates\Post;

use \InfobipSDK\Enums\CouponTitleContentType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ShippingDiscountCouponTitleContent extends DTO
{
    #[Required]
    public CouponTitleContentType $type;
}
