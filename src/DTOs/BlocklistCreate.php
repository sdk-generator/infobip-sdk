<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ToCreateArray;
use \InfobipSDK\Enums\CreatableChannel;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class BlocklistCreate extends DTO
{
    public string $accountKey;

    public CreatableChannel $channel;

    #[Required, Length(min: 1)]
    public ToCreateArray $destinations;

    #[Length(min: 1, max: 255)]
    public string $sender;
}
