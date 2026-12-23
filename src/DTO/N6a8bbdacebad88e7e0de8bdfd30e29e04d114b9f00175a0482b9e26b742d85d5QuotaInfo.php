<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class N6a8bbdacebad88e7e0de8bdfd30e29e04d114b9f00175a0482b9e26b742d85d5QuotaInfo extends DTO
{
    public int $dailyQuota;

    public int $estimatedNextMonthPromotionQuota;

    public int $monthlyPromotionQuota;

    public int $remainingDailyQuota;

    public int $remainingMonthlyPromotionQuota;
}
