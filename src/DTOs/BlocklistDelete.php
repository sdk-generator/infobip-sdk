<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BlocklistDeleteDestinations;
use \InfobipSDK\Enums\{DeletableChannel, SourceType};
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class BlocklistDelete extends DTO
{
    public string $accountKey;

    public DeletableChannel $channel;

    #[Required, Items(min: 1)]
    public BlocklistDeleteDestinations $destinations;

    #[Length(min: 1, max: 255)]
    public string $sender;

    public SourceType $sourceType;
}
