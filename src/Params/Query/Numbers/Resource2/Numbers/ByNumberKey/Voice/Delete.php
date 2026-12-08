<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Numbers\Resource2\Numbers\ByNumberKey\Voice;

final class Delete extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'channel' => 'channel',
        ],
    ];

    public ?\InfobipSDK\Enums\Numbers\Resource2\Numbers\ByNumberKey\Voice\Delete\Query\QueryChannelEnum $channel;

    public function __construct(\InfobipSDK\Enums\Numbers\Resource2\Numbers\ByNumberKey\Voice\Delete\Query\QueryChannelEnum|null|\SDKGenerator\Runtime\Omitted $channel = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($channel !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->channel = $channel;
        }
        $this->validateLevel('request');
    }
}
