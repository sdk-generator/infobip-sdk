<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BlocklistResponseArray;
use \InfobipSDK\DTOs\Platform\Resource1\Blocklists\Get\PagingResponse;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BlocklistGetResponse extends DTO
{
    #[Required]
    public PagingResponse $paging;

    #[Required]
    public BlocklistResponseArray $results;
}
