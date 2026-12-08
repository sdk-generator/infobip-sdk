<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Subscriptions\Resource1\Subscription\ByChannel;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'applicationId' => 'applicationId',
            'callsConfigurationId' => 'callsConfigurationId',
            'channel' => 'channel',
            'entityId' => 'entityId',
            'page' => 'page',
            'resource' => 'resource',
            'size' => 'size',
            'user' => 'user',
        ],
    ];

    protected const array SERIALIZATION = [
        'applicationId' => 'multi',
        'callsConfigurationId' => 'multi',
        'entityId' => 'multi',
        'resource' => 'multi',
        'user' => 'multi',
    ];

    protected const array VALIDATION = [
        'applicationId' => [
            'items' => [
                'type' => 'string',
                'rules' => [
                    'minLength' => 0,
                    'maxLength' => 255,
                ],
            ],
        ],
        'callsConfigurationId' => [
            'items' => [
                'type' => 'string',
                'rules' => [
                    'minLength' => 0,
                    'maxLength' => 128,
                ],
            ],
        ],
        'entityId' => [
            'items' => [
                'type' => 'string',
                'rules' => [
                    'minLength' => 0,
                    'maxLength' => 255,
                ],
            ],
        ],
        'resource' => [
            'items' => [
                'type' => 'string',
                'rules' => [
                    'minLength' => 0,
                    'maxLength' => 255,
                ],
            ],
        ],
        'user' => [
            'items' => [
                'type' => 'string',
                'rules' => [
                    'minLength' => 0,
                    'maxLength' => 255,
                ],
            ],
        ],
    ];

    /** @var list<string>|null */
    public ?array $applicationId;
    /** @var list<string>|null */
    public ?array $callsConfigurationId;
    public ?string $channel;
    /** @var list<string>|null */
    public ?array $entityId;
    public ?string $page;
    /** @var list<string>|null */
    public ?array $resource;
    public ?string $size;
    /** @var list<string>|null */
    public ?array $user;

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $applicationId
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $callsConfigurationId
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $entityId
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $resource
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $user
     */
    public function __construct(array|null|\SDKGenerator\Runtime\Omitted $applicationId = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $callsConfigurationId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $channel = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $entityId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $resource = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $size = \SDKGenerator\Runtime\Omitted::Value, array|null|\SDKGenerator\Runtime\Omitted $user = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($applicationId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->applicationId = $applicationId;
        }
        if ($callsConfigurationId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->callsConfigurationId = $callsConfigurationId;
        }
        if ($channel !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->channel = $channel;
        }
        if ($entityId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->entityId = $entityId;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($resource !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->resource = $resource;
        }
        if ($size !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->size = $size;
        }
        if ($user !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->user = $user;
        }
        $this->validateLevel('request');
    }
}
