<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class QuotaInfo extends DTO
{
    public int $dailyQuota;

    public int $estimatedNextMonthPromotionQuota;

    public int $monthlyPromotionQuota;

    public int $remainingDailyQuota;

    public int $remainingMonthlyPromotionQuota;
}
