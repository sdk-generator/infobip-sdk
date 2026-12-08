<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Forms\Resource1\Forms;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'formStatus' => 'formStatus',
            'formType' => 'formType',
            'limit' => 'limit',
            'offset' => 'offset',
        ],
    ];

    protected const array VALIDATION = [
        'limit' => [
            'format' => 'int32',
        ],
        'offset' => [
            'format' => 'int32',
        ],
    ];

    public ?\InfobipSDK\Enums\N082acced121042a63992bde26d4dd141353f7b2633c33f797139d71d4bef2a93\FormStatus $formStatus;
    public ?\InfobipSDK\Enums\Forms\Resource1\Forms\Get\Query\FormTypeEnum $formType;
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

    public function __construct(\InfobipSDK\Enums\N082acced121042a63992bde26d4dd141353f7b2633c33f797139d71d4bef2a93\FormStatus|null|\SDKGenerator\Runtime\Omitted $formStatus = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\Forms\Resource1\Forms\Get\Query\FormTypeEnum|null|\SDKGenerator\Runtime\Omitted $formType = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $offset = \SDKGenerator\Runtime\Omitted::Value)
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
