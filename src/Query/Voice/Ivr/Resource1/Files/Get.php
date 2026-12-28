<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Voice\Ivr\Resource1\Files;

use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $messageId;

    public string $number;

    #[Format('int32')]
    public int $page;

    #[Format('int32')]
    public int $pageSize;
}
