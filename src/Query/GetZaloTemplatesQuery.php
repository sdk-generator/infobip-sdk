<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\TemplateStatus;
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class GetZaloTemplatesQuery extends QueryParams
{
    #[Format('int32')]
    public int $page;

    #[Format('int32'), Range(min: 1, max: 100)]
    public int $size;

    public TemplateStatus $status;
}
