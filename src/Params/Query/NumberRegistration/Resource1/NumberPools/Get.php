<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\NumberRegistration\Resource1\NumberPools;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    protected const array VALIDATION = [
        'page' => [
            'format' => 'int32',
        ],
        'size' => [
            'format' => 'int32',
        ],
    ];

    public ?\InfobipSDK\Enums\NumberPoolAvailabilityEnum $availability;
    public ?int $page {
        set {
            $this->assigning('page', $value);
            $this->page = $value;
        }
    }
    public ?string $registrarRecordId;
    public ?int $size {
        set {
            $this->assigning('size', $value);
            $this->size = $value;
        }
    }

    public function __construct(\InfobipSDK\Enums\NumberPoolAvailabilityEnum|null|\SDKGenerator\Runtime\Omitted $availability = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $registrarRecordId = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $size = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($availability !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->availability = $availability;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($registrarRecordId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->registrarRecordId = $registrarRecordId;
        }
        if ($size !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->size = $size;
        }
        $this->validateLevel('request');
    }
}
