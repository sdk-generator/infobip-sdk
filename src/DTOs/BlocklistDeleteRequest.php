<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BlocklistDeleteRequestBlocklist;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class BlocklistDeleteRequest extends DTO
{
    #[Required, Items(min: 1)]
    public BlocklistDeleteRequestBlocklist $blocklist;
}
