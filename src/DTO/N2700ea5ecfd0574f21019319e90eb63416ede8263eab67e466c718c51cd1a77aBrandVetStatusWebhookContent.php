<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aWebhookBrandVetStatus,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aWebhookBrandVettingType
};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandVetStatusWebhookContent extends DTO
{
    public string $brandId;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aWebhookBrandVetStatus $brandVettingStatus;

    public string $vetId;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aWebhookBrandVettingType $vetType;

    #[Format('int32')]
    public int $vettingScore;
}
