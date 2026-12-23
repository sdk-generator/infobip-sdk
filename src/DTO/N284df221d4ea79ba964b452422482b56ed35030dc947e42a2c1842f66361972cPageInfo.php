<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cPageInfo extends DTO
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
