<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\Numbers\Resource2\Numbers\ByNumberKey\Voice\Get\QueryChannel;
use \SDKRuntime\Request\QueryParams;

final class GetVoiceSetupOnNumberQuery extends QueryParams
{
    public QueryChannel $channel;
}
