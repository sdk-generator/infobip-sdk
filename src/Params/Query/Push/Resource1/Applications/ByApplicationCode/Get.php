<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Push\Resource1\Applications\ByApplicationCode;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?bool $useAppCodeAsAppId;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $useAppCodeAsAppId = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($useAppCodeAsAppId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->useAppCodeAsAppId = $useAppCodeAsAppId;
        }
        $this->validateLevel('request');
    }
}
