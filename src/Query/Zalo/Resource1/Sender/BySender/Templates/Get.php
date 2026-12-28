<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Zalo\Resource1\Sender\BySender\Templates;

use \InfobipSDK\Enums\Zalo\Resource1\Sender\BySender\Templates\Get\TemplateStatus;
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Format('int32')]
    public int $page;

    #[Format('int32'), Range(min: 1, max: 100)]
    public int $size;

    public TemplateStatus $status;
}
