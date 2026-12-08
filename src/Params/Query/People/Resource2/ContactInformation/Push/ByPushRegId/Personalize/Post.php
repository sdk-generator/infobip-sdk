<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\People\Resource2\ContactInformation\Push\ByPushRegId\Personalize;

final class Post extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'forceDepersonalize' => 'forceDepersonalize',
            'keepAsLead' => 'keepAsLead',
            'returnPush' => 'returnPush',
            'setDeviceAsPrimary' => 'setDeviceAsPrimary',
        ],
    ];

    public ?bool $forceDepersonalize;
    public ?bool $keepAsLead;
    public ?bool $returnPush;
    public ?bool $setDeviceAsPrimary;

    public function __construct(bool|null|\SDKGenerator\Runtime\Omitted $forceDepersonalize = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $keepAsLead = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $returnPush = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $setDeviceAsPrimary = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($forceDepersonalize !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->forceDepersonalize = $forceDepersonalize;
        }
        if ($keepAsLead !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->keepAsLead = $keepAsLead;
        }
        if ($returnPush !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->returnPush = $returnPush;
        }
        if ($setDeviceAsPrimary !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->setDeviceAsPrimary = $setDeviceAsPrimary;
        }
        $this->validateLevel('request');
    }
}
