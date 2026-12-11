<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Rcs\Resource1\Senders\BySender\Templates;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?\InfobipSDK\Enums\RcsTemplateApiStatusEnum $status;

    public function __construct(\InfobipSDK\Enums\RcsTemplateApiStatusEnum|null|\SDKGenerator\Runtime\Omitted $status = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->status = $status;
        }
        $this->validateLevel('request');
    }
}
