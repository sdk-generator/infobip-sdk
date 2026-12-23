<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class CursorPageInfo3 extends DTO
{
    #[Format('int32')]
    public int $limit;

    public string $nextCursor;
}
