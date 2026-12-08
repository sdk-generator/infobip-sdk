<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Email\Resource1\Suppressions;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'domainName',
        'type',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'createdDateFrom' => 'createdDateFrom',
            'createdDateTo' => 'createdDateTo',
            'domainName' => 'domainName',
            'emailAddress' => 'emailAddress',
            'page' => 'page',
            'recipientDomain' => 'recipientDomain',
            'size' => 'size',
            'type' => 'type',
        ],
    ];

    protected const array VALIDATION = [
        'page' => [
            'minimum' => 0,
        ],
        'size' => [
            'minimum' => 1,
            'maximum' => 1000,
        ],
    ];

    public ?string $createdDateFrom;
    public ?string $createdDateTo;
    public string $domainName;
    public ?string $emailAddress;
    public ?int $page {
        set {
            $this->assigning('page', $value);
            $this->page = $value;
        }
    }
    public ?string $recipientDomain;
    public ?int $size {
        set {
            $this->assigning('size', $value);
            $this->size = $value;
        }
    }
    public \InfobipSDK\Enums\N53ea038e2044401649ce25e79296cd97fe7d6f7f97d15a035e41419183f810a1\ApiSuppressionType $type;

    public function __construct(string $domainName, \InfobipSDK\Enums\N53ea038e2044401649ce25e79296cd97fe7d6f7f97d15a035e41419183f810a1\ApiSuppressionType $type, string|null|\SDKGenerator\Runtime\Omitted $createdDateFrom = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $createdDateTo = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $emailAddress = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $recipientDomain = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $size = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($createdDateFrom !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->createdDateFrom = $createdDateFrom;
        }
        if ($createdDateTo !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->createdDateTo = $createdDateTo;
        }
        $this->domainName = $domainName;
        if ($emailAddress !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->emailAddress = $emailAddress;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($recipientDomain !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->recipientDomain = $recipientDomain;
        }
        if ($size !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->size = $size;
        }
        $this->type = $type;
        $this->validateLevel('request');
    }
}
