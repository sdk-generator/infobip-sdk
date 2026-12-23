<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \InfobipSDK\Enums\VoiceChannel;
use \SDKRuntime\Request\QueryParams;

final class ChannelQuery extends QueryParams
{
    public VoiceChannel $channel;
}
