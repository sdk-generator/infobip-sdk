<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandVetStatus,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aVettingProvider,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aVettingType
};
use \SDKRuntime\Attributes\{Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandVet extends DTO
{
    #[ResponseOnly]
    public string $brandId;

    #[ResponseOnly]
    public string $enhancedVettedDate;

    #[ResponseOnly]
    public bool $imported;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aVettingProvider $importedVetProvider;

    #[ResponseOnly]
    public int $score;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandVetStatus $status;

    #[Required]
    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aVettingType $type;

    #[ResponseOnly]
    public string $vetId;

    #[ResponseOnly]
    public string $vettedDate;
}
