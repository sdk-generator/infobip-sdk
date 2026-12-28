<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Range, Required};
use \SDKRuntime\Models\DTO;

final class PagingInfo extends DTO
{
    #[Range(min: 0)]
    public int $page;

    #[Range(min: 1, max: 100)]
    public int $size;

    #[Required]
    public int $totalPages;

    #[Required]
    public int $totalResults;
}
