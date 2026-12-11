<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Ccaas\Resource2\ConversationForms\Forms;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    protected const bool USES_WIRE_ATTRIBUTES = false;

    protected const array VALIDATION = [
        'limit' => [
            'maximum' => 999,
        ],
    ];

    public ?string $isDefault;
    public ?string $isEnabled;
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    public ?string $orderBy;
    public ?int $page;
    public ?string $title;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $isDefault = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $isEnabled = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $orderBy = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $page = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $title = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($isDefault !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->isDefault = $isDefault;
        }
        if ($isEnabled !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->isEnabled = $isEnabled;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($orderBy !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->orderBy = $orderBy;
        }
        if ($page !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->page = $page;
        }
        if ($title !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->title = $title;
        }
        $this->validateLevel('request');
    }
}
