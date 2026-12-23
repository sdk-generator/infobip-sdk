<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\Channel3;
use \SDKRuntime\Request\QueryParams;

final class ChannelQuery extends QueryParams
{
    public Channel3 $channel;
}
