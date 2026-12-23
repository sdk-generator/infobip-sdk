<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPromotionMethodType;
use \SDKRuntime\Models\DTO;

final class N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aCampaignBuilderResultCta extends DTO
{
    public string $description;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPromotionMethodType $promotionMethod;
}
