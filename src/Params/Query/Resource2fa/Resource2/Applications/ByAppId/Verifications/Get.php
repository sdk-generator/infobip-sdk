<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Resource2fa\Resource2\Applications\ByAppId\Verifications;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'msisdn',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'msisdn' => 'msisdn',
            'sent' => 'sent',
            'verified' => 'verified',
        ],
    ];

    public string $msisdn;
    public ?bool $sent;
    public ?bool $verified;

    public function __construct(string $msisdn, bool|null|\SDKGenerator\Runtime\Omitted $sent = \SDKGenerator\Runtime\Omitted::Value, bool|null|\SDKGenerator\Runtime\Omitted $verified = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->msisdn = $msisdn;
        if ($sent !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->sent = $sent;
        }
        if ($verified !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->verified = $verified;
        }
        $this->validateLevel('request');
    }
}
