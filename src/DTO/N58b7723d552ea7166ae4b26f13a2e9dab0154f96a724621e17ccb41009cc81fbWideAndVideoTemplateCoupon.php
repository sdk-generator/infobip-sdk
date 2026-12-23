<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Discriminator, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbWideAndVideoTemplateCoupon extends DTO
{
    #[Required, Length(min: 1, max: 18)]
    public string $description;

    #[Length(min: 1, max: 500)]
    public string $schemeAndroid;

    #[Length(min: 1, max: 500)]
    public string $schemeIos;

    #[Discriminator('type', ['FREE_COUPON' => N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbFreeCouponTitleContent::class, 'PERCENTAGE_DISCOUNT_COUPON' => N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbPercentageDiscountCouponTitleContent::class, 'PRICE_DISCOUNT_COUPON' => N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbPriceDiscountCouponTitleContent::class, 'SHIPPING_DISCOUNT_COUPON' => N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbShippingDiscountCouponTitleContent::class, 'UP_COUPON' => N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbUpCouponTitleContent::class]), Required]
    public N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbFreeCouponTitleContent|N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbPercentageDiscountCouponTitleContent|N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbPriceDiscountCouponTitleContent|N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbShippingDiscountCouponTitleContent|N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbUpCouponTitleContent $title;

    #[Required, Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 1, max: 500)]
    public string $urlMobile;

    #[Length(min: 1, max: 500)]
    public string $urlPc;
}
