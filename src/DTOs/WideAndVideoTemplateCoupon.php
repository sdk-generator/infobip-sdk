<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class WideAndVideoTemplateCoupon extends DTO
{
    #[Required, Length(min: 1, max: 18)]
    public string $description;

    #[Length(min: 1, max: 500)]
    public string $schemeAndroid;

    #[Length(min: 1, max: 500)]
    public string $schemeIos;

    #[Discriminator('type', ['FREE_COUPON' => FreeCouponTitleContent2::class, 'PERCENTAGE_DISCOUNT_COUPON' => PercentageDiscountCouponTitleContent2::class, 'PRICE_DISCOUNT_COUPON' => PriceDiscountCouponTitleContent2::class, 'SHIPPING_DISCOUNT_COUPON' => ShippingDiscountCouponTitleContent2::class, 'UP_COUPON' => UpCouponTitleContent2::class]), Required]
    public FreeCouponTitleContent2|PercentageDiscountCouponTitleContent2|PriceDiscountCouponTitleContent2|ShippingDiscountCouponTitleContent2|UpCouponTitleContent2 $title;

    #[Required, Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 1, max: 500)]
    public string $urlMobile;

    #[Length(min: 1, max: 500)]
    public string $urlPc;
}
