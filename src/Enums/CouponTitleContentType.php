<?php
declare(strict_types=1);

namespace InfobipSDK\Enums;

enum CouponTitleContentType: string
{
    case FREECOUPON = 'FREE_COUPON';
    case PERCENTAGEDISCOUNTCOUPON = 'PERCENTAGE_DISCOUNT_COUPON';
    case PRICEDISCOUNTCOUPON = 'PRICE_DISCOUNT_COUPON';
    case SHIPPINGDISCOUNTCOUPON = 'SHIPPING_DISCOUNT_COUPON';
    case UPCOUPON = 'UP_COUPON';
}
