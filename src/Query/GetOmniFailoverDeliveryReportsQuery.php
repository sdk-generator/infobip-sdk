<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11OmniChannel;
use \SDKRuntime\Attributes\{Format, Range};
use \SDKRuntime\Request\QueryParams;

final class GetOmniFailoverDeliveryReportsQuery extends QueryParams
{
    public string $bulkId;

    public E204fb2d0d1568cbfe90b245006e95aab18e580484154f085b8348d2e991bc11OmniChannel $channel;

    #[Format('int32'), Range(max: 1000)]
    public int $limit;

    public string $messageId;
}
