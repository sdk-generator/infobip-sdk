<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Rcs\Resource1\Senders\BySender\Templates;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'status' => 'status',
        ],
    ];

    public ?\InfobipSDK\Enums\C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913\RcsTemplateApiStatus $status;

    public function __construct(\InfobipSDK\Enums\C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913\RcsTemplateApiStatus|null|\SDKGenerator\Runtime\Omitted $status = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->status = $status;
        }
        $this->validateLevel('request');
    }
}
