<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cCouponTitleContentType;
use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class N58b7723d552ea7166ae4b26f13a2e9dab0154f96a724621e17ccb41009cc81fbPriceDiscountCouponTitleContent extends DTO
{
    #[Required]
    public N3995f10686be3e5fc42bb37b4419fd7fe2425eaa12f76cbe136803640cfabe2cCouponTitleContentType $type;

    #[Format('int32'), Range(min: 1, max: 99999999)]
    public int $couponTitle;
}
