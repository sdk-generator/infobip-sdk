<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BlocklistCreateArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class BlocklistCreateRequest extends DTO
{
    #[Required, Length(min: 1)]
    public BlocklistCreateArray $blocklist;
}
