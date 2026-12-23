<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\Numbers\Resource2\Numbers\ByNumberKey\Voice\Delete\QueryChannel;
use \SDKRuntime\Request\QueryParams;

final class DeleteVoiceSetupOnNumberQuery extends QueryParams
{
    public QueryChannel $channel;
}
