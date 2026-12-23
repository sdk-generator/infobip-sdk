<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aNetwork,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aNetworkState
};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aNetworkStatus extends DTO
{
    public string $brandTier;

    public string $messageClass;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aNetwork $network;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aNetworkState $state;

    #[Format('int32')]
    public int $throughput;
}
