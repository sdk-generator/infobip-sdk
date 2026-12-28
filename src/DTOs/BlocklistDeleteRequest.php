<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BlocklistDeleteArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class BlocklistDeleteRequest extends DTO
{
    #[Required, Length(min: 1)]
    public BlocklistDeleteArray $blocklist;
}
