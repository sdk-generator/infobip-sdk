<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Type31;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class SimpleReportMessage extends DTO
{
    #[RequestOnly]
    public string $text;

    #[RequestOnly]
    public Type31 $type;
}
