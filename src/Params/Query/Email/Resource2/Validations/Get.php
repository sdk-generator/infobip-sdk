<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Email\Resource2\Validations;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'catchAll' => 'catchAll',
            'cursor' => 'cursor',
            'destination' => 'destination',
            'disposable' => 'disposable',
            'risk' => 'risk',
            'roleBased' => 'roleBased',
            'size' => 'size',
            'validMailbox' => 'validMailbox',
            'validSyntax' => 'validSyntax',
            'validatedDateFrom' => 'validatedDateFrom',
            'validatedDateTo' => 'validatedDateTo',
            'validationRequestId' => 'validationRequestId',
        ],
    ];

    protected const array SERIALIZATION = [
        'destination' => 'multi',
    ];

    protected const array VALIDATION = [
        'destination' => [
            'minItems' => 0,
            'maxItems' => 100,
            'items' => [
                'type' => 'string',
                'rules' => [
                    'minLength' => 1,
                    'maxLength' => 320,
                ],
            ],
        ],
        'size' => [
            'minimum' => 1,
            'maximum' => 1000,
            'format' => 'int32',
        ],
        'validMailbox' => [
            'pattern' => '^(true|false|unknown)$',
        ],
        'validationRequestId' => [
            'minLength' => 0,
            'maxLength' => 200,
        ],
    ];

    public ?bool $catchAll;
    public ?string $cursor;
    /** @var list<string>|null */
    public ?array $destination;
    public ?bool $disposable;
    public ?\InfobipSDK\Enums\N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffff\ApiRisk $risk;
    public ?bool $roleBased;
    public ?int $size {
        set {
            $this->assigning('size', $value);
            $this->size = $value;
        }
    }
    public ?string $validMailbox {
        set {
            $this->assigning('validMailbox', $value);
            $this->validMailbox = $value;
        }
    }
    public ?bool $validSyntax;
    public ?string $validatedDateFrom;
    public ?string $validatedDateTo;
    public ?string $validationRequestId {
        set {
            $this->assigning('validationRequestId', $value);
            $this->validationRequestId = $value;
        }
    }

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $destination
     */
    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $catchAll = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $cursor = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $destination = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $disposable = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\N45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffff\ApiRisk|null|\SDKGenerator\Runtime\Omitted $risk = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $roleBased = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $size = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $validMailbox = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $validSyntax = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $validatedDateFrom = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $validatedDateTo = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $validationRequestId = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($catchAll !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->catchAll = $catchAll;
        }
        if ($cursor !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->cursor = $cursor;
        }
        if ($destination !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->destination = $destination;
        }
        if ($disposable !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->disposable = $disposable;
        }
        if ($risk !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->risk = $risk;
        }
        if ($roleBased !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->roleBased = $roleBased;
        }
        if ($size !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->size = $size;
        }
        if ($validMailbox !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->validMailbox = $validMailbox;
        }
        if ($validSyntax !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->validSyntax = $validSyntax;
        }
        if ($validatedDateFrom !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->validatedDateFrom = $validatedDateFrom;
        }
        if ($validatedDateTo !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->validatedDateTo = $validatedDateTo;
        }
        if ($validationRequestId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->validationRequestId = $validationRequestId;
        }
        $this->validateLevel('request');
    }
}
