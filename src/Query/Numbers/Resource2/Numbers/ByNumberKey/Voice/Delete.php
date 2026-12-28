<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Numbers\Resource2\Numbers\ByNumberKey\Voice;

use \InfobipSDK\Enums\VoiceChannelSetupChannel;
use \SDKRuntime\Request\QueryParams;

final class Delete extends QueryParams
{
    public VoiceChannelSetupChannel $channel;
}
