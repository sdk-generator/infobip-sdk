<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\PromotionMethodType;
use \SDKRuntime\Models\DTO;

final class CampaignBuilderResultCta extends DTO
{
    public string $description;

    public PromotionMethodType $promotionMethod;
}
