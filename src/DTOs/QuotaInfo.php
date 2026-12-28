<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class QuotaInfo extends DTO
{
    public int $dailyQuota;

    public int $estimatedNextMonthPromotionQuota;

    public int $monthlyPromotionQuota;

    public int $remainingDailyQuota;

    public int $remainingMonthlyPromotionQuota;
}
