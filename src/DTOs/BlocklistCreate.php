<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BlocklistCreateDestinations;
use \InfobipSDK\Enums\CreatableChannel;
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class BlocklistCreate extends DTO
{
    public string $accountKey;

    public CreatableChannel $channel;

    #[Required, Items(min: 1)]
    public BlocklistCreateDestinations $destinations;

    #[Length(min: 1, max: 255)]
    public string $sender;
}
