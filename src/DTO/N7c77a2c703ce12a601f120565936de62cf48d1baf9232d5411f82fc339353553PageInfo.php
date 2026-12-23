<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553PageInfo extends DTO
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
