<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Signals\Resource2\Configs\Blocking\Get;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class PageInfo extends DTO
{
    #[Required, Format('int32'), Range(min: 0)]
    public int $page;

    #[Required, Format('int32'), Range(min: 1)]
    public int $size;

    #[Required, Format('int32'), Range(min: 0)]
    public int $totalPages;

    #[Required, Range(min: 0)]
    public int $totalResults;
}
