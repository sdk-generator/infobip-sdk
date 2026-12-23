<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BlocklistGetResponseResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BlocklistGetResponse extends DTO
{
    #[Required]
    public PagingResponse $paging;

    #[Required]
    public BlocklistGetResponseResults $results;
}
