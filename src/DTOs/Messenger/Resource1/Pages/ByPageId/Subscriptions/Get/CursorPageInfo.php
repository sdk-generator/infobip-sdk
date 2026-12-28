<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs\Messenger\Resource1\Pages\ByPageId\Subscriptions\Get;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class CursorPageInfo extends DTO
{
    #[Format('int32')]
    public int $limit;

    public string $nextCursor;
}
