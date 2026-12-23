<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPageInfo extends DTO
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
