<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Forms\Resource1\Forms;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    protected const array VALIDATION = [
        'limit' => [
            'format' => 'int32',
        ],
        'offset' => [
            'format' => 'int32',
        ],
    ];

    public ?\InfobipSDK\Enums\FormStatusEnum $formStatus;
    public ?\InfobipSDK\Enums\FormType\Resource1FormsEnum $formType;
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    public ?int $offset {
        set {
            $this->assigning('offset', $value);
            $this->offset = $value;
        }
    }

    public function __construct(\InfobipSDK\Enums\FormStatusEnum|null|\SDKGenerator\Runtime\Omitted $formStatus = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\FormType\Resource1FormsEnum|null|\SDKGenerator\Runtime\Omitted $formType = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $offset = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($formStatus !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->formStatus = $formStatus;
        }
        if ($formType !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->formType = $formType;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($offset !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->offset = $offset;
        }
        $this->validateLevel('request');
    }
}
