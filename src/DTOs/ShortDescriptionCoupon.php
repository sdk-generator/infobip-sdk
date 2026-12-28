<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\KakaoChingu\Resource1\Logs\Get\{
    FreeCouponTitleContent, PercentageDiscountCouponTitleContent, PriceDiscountCouponTitleContent,
    ShippingDiscountCouponTitleContent, UpCouponTitleContent
};
use \SDKRuntime\Attributes\{Discriminator, Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class ShortDescriptionCoupon extends DTO
{
    #[Required, Length(min: 1, max: 12)]
    public string $description;

    public string $schemeAndroid;

    public string $schemeIOS;

    #[Discriminator('type', ['FREE_COUPON' => FreeCouponTitleContent::class, 'PERCENTAGE_DISCOUNT_COUPON' => PercentageDiscountCouponTitleContent::class, 'PRICE_DISCOUNT_COUPON' => PriceDiscountCouponTitleContent::class, 'SHIPPING_DISCOUNT_COUPON' => ShippingDiscountCouponTitleContent::class, 'UP_COUPON' => UpCouponTitleContent::class]), Required]
    public FreeCouponTitleContent|PercentageDiscountCouponTitleContent|PriceDiscountCouponTitleContent|ShippingDiscountCouponTitleContent|UpCouponTitleContent $title;

    #[Required, Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 1)]
    public string $urlMobile;

    public string $urlPC;
}
