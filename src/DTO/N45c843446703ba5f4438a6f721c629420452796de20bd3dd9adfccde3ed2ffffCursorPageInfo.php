<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffffCursorPageInfo extends DTO
{
    #[Required]
    public string $nextCursor;

    #[Required]
    public string $previousCursor;

    #[Required, Format('int32'), Range(min: 1)]
    public int $size;
}
