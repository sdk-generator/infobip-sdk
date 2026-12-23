<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BlocklistEventRequestResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BlocklistEventRequest extends DTO
{
    #[Required]
    public BlocklistEventRequestResults $results;
}
