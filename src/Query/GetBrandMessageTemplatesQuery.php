<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Attributes\{Format, Length, Range};
use \SDKRuntime\Request\QueryParams;

final class GetBrandMessageTemplatesQuery extends QueryParams
{
    #[Format('int32')]
    public int $page;

    #[Length(min: 0, max: 40)]
    public string $senderGroupKey;

    #[Length(min: 0, max: 40)]
    public string $senderKey;

    public string $since;

    #[Format('int32'), Range(min: 1)]
    public int $size;
}
