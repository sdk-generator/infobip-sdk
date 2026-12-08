<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\NumberReputation\Resource1\Businesses;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'businessName' => 'businessName',
            'page' => 'page',
            'registeredFrom' => 'registeredFrom',
            'registeredTo' => 'registeredTo',
            'size' => 'size',
            'status' => 'status',
        ],
    ];

    protected const array SERIALIZATION = [
        'status' => 'multi',
    ];

    protected const array VALIDATION = [
        'page' => [
            'format' => 'int32',
        ],
        'size' => [
            'format' => 'int32',
        ],
        'status' => [
            'items' => [
                'type' => 'string',
                'rules' => [
                    'enum' => [
                        'ERROR_DUNS_MISMATCH',
                        'PENDING',
                        'REGISTERED',
                        'UNKNOWN',
                    ],
                ],
            ],
        ],
    ];

    public ?string $businessName;
    public ?int $page {
        set {
            $this->assigning('page', $value);
            $this->page = $value;
        }
    }
    public ?string $registeredFrom;
    public ?string $registeredTo;
    public ?int $size {
        set {
            $this->assigning('size', $value);
            $this->size = $value;
        }
    }
    /** @var list<string>|null */
    public ?array $status;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $status
     */
    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $businessName = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $registeredFrom = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $registeredTo = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $size = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $status = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($businessName !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->businessName = $businessName;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($registeredFrom !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->registeredFrom = $registeredFrom;
        }
        if ($registeredTo !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->registeredTo = $registeredTo;
        }
        if ($size !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->size = $size;
        }
        if ($status !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->status = $status;
        }
        $this->validateLevel('request');
    }
}
