<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BlocklistCreateRequestBlocklist;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class BlocklistCreateRequest extends DTO
{
    #[Required, Items(min: 1)]
    public BlocklistCreateRequestBlocklist $blocklist;
}
