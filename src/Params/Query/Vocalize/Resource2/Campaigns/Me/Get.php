<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Vocalize\Resource2\Campaigns\Me;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    public ?bool $activeOnly;
    public ?bool $hasScores;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $activeOnly = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $hasScores = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($activeOnly !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->activeOnly = $activeOnly;
        }
        if ($hasScores !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->hasScores = $hasScores;
        }
        $this->validateLevel('request');
    }
}
