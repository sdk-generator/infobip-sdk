<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454CursorPageInfo extends DTO
{
    #[Format('int32')]
    public int $limit;

    public string $nextCursor;
}
