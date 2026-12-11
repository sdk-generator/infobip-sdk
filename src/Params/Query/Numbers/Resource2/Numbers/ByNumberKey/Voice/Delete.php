<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Numbers\Resource2\Numbers\ByNumberKey\Voice;

final class Delete extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?\InfobipSDK\Enums\VoiceChannelEnum $channel;

    public function __construct(\InfobipSDK\Enums\VoiceChannelEnum|null|\SDKGenerator\Runtime\Omitted $channel = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($channel !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->channel = $channel;
        }
        $this->validateLevel('request');
    }
}
