<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Platform\Resource1\Blocklists;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'accountKey' => 'accountKey',
            'campaign' => 'campaign',
            'channel' => 'channel',
            'createdDateFrom' => 'createdDateFrom',
            'createdDateTo' => 'createdDateTo',
            'destination' => 'destination',
            'getAllAccountKeysBlocklists' => 'getAllAccountKeysBlocklists',
            'page' => 'page',
            'sender' => 'sender',
            'size' => 'size',
            'sourceType' => 'sourceType',
        ],
    ];

    protected const array VALIDATION = [
        'campaign' => [
            'minLength' => 1,
            'maxLength' => 255,
        ],
        'destination' => [
            'minLength' => 1,
            'maxLength' => 255,
        ],
        'page' => [
            'minimum' => 0,
        ],
        'sender' => [
            'minLength' => 1,
            'maxLength' => 255,
        ],
        'size' => [
            'minimum' => 1,
            'maximum' => 1000,
        ],
    ];

    public ?string $accountKey;
    public ?string $campaign {
        set {
            $this->assigning('campaign', $value);
            $this->campaign = $value;
        }
    }
    public ?\InfobipSDK\Enums\N2c1d05f3dc2f46851efe83e0fa7d26e3f8a2e8ee522f9adaaba58b0a33a2be33\ViewableChannel $channel;
    public ?string $createdDateFrom;
    public ?string $createdDateTo;
    public ?string $destination {
        set {
            $this->assigning('destination', $value);
            $this->destination = $value;
        }
    }
    public ?bool $getAllAccountKeysBlocklists;
    public ?int $page {
        set {
            $this->assigning('page', $value);
            $this->page = $value;
        }
    }
    public ?string $sender {
        set {
            $this->assigning('sender', $value);
            $this->sender = $value;
        }
    }
    public ?int $size {
        set {
            $this->assigning('size', $value);
            $this->size = $value;
        }
    }
    public ?\InfobipSDK\Enums\N2c1d05f3dc2f46851efe83e0fa7d26e3f8a2e8ee522f9adaaba58b0a33a2be33\SourceType $sourceType;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $accountKey = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $campaign = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\N2c1d05f3dc2f46851efe83e0fa7d26e3f8a2e8ee522f9adaaba58b0a33a2be33\ViewableChannel|null|\SDKGenerator\Runtime\Omitted $channel = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $createdDateFrom = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $createdDateTo = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $destination = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $getAllAccountKeysBlocklists = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $sender = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $size = \SDKGenerator\Runtime\Omitted::Value, \InfobipSDK\Enums\N2c1d05f3dc2f46851efe83e0fa7d26e3f8a2e8ee522f9adaaba58b0a33a2be33\SourceType|null|\SDKGenerator\Runtime\Omitted $sourceType = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($accountKey !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->accountKey = $accountKey;
        }
        if ($campaign !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->campaign = $campaign;
        }
        if ($channel !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->channel = $channel;
        }
        if ($createdDateFrom !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->createdDateFrom = $createdDateFrom;
        }
        if ($createdDateTo !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->createdDateTo = $createdDateTo;
        }
        if ($destination !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->destination = $destination;
        }
        if ($getAllAccountKeysBlocklists !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->getAllAccountKeysBlocklists = $getAllAccountKeysBlocklists;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($sender !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sender = $sender;
        }
        if ($size !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->size = $size;
        }
        if ($sourceType !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sourceType = $sourceType;
        }
        $this->validateLevel('request');
    }
}
