<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Ccaas\Resource2\ConversationForms\Triggers;

use \SDKRuntime\Attributes\Range;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Range(max: 999)]
    public int $limit;

    public string $orderBy;

    public int $page;

    public string $title;
}
