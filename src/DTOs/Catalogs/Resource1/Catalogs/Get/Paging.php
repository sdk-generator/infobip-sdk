<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Catalogs\Resource1\Catalogs\Get;

use \SDKRuntime\Attributes\{Format, Required};
use \SDKRuntime\Models\DTO;

final class Paging extends DTO
{
    #[Required, Format('int32')]
    public int $page;

    #[Required, Format('int32')]
    public int $size;

    #[Required, Format('int32')]
    public int $totalPages;

    #[Required]
    public int $totalResults;
}
