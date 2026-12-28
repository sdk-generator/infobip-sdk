<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Email\Resource2\Validations\Get;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class CursorPageInfo extends DTO
{
    #[Required]
    public string $nextCursor;

    #[Required]
    public string $previousCursor;

    #[Required, Format('int32'), Range(min: 1)]
    public int $size;
}
