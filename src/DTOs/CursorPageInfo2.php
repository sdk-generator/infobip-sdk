<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class CursorPageInfo2 extends DTO
{
    #[Required]
    public string $nextCursor;

    #[Required]
    public string $previousCursor;

    #[Required, Format('int32'), Range(min: 1)]
    public int $size;
}
