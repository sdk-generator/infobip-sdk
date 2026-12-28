<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Messenger\Resource1\Pages\ByPageId\Subscriptions;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public string $cursor;

    public Strings $customAudienceIds;

    #[Format('int32'), Range(min: 1, max: 1000)]
    public int $limit;

    public bool $useCursor;
}
