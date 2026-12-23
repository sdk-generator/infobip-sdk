<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Discriminator, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cShortDescriptionCoupon extends DTO
{
    #[Required, Length(min: 1, max: 12)]
    public string $description;

    public string $schemeAndroid;

    public string $schemeIOS;

    #[Discriminator('type', ['FREE_COUPON' => N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cFreeCouponTitleContent::class, 'PERCENTAGE_DISCOUNT_COUPON' => N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cPercentageDiscountCouponTitleContent::class, 'PRICE_DISCOUNT_COUPON' => N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cPriceDiscountCouponTitleContent::class, 'SHIPPING_DISCOUNT_COUPON' => N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cShippingDiscountCouponTitleContent::class, 'UP_COUPON' => N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cUpCouponTitleContent::class]), Required]
    public N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cFreeCouponTitleContent|N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cPercentageDiscountCouponTitleContent|N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cPriceDiscountCouponTitleContent|N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cShippingDiscountCouponTitleContent|N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cUpCouponTitleContent $title;

    #[Required, Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 1)]
    public string $urlMobile;

    public string $urlPC;
}
