<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Communication\Resource1\Flows\ByCampaignId\Participants;

final class Delete extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'email' => 'email',
            'externalId' => 'externalId',
            'phone' => 'phone',
        ],
    ];

    public ?string $email;
    public ?string $externalId;
    public ?string $phone;

    public function __construct(string|null|\SDKGenerator\Runtime\Omitted $email = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $externalId = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $phone = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($email !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->email = $email;
        }
        if ($externalId !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->externalId = $externalId;
        }
        if ($phone !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->phone = $phone;
        }
        $this->validateLevel('request');
    }
}
