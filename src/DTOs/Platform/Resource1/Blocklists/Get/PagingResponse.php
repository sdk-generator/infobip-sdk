<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Platform\Resource1\Blocklists\Get;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class PagingResponse extends DTO
{
    #[Required, Format('int32')]
    public int $page;

    #[Required, Format('int32')]
    public int $size;

    #[Required, Format('int32')]
    public int $totalPages;

    #[Required, Format('int32')]
    public int $totalResults;
}
