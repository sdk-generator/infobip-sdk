<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Camara\NumberVerification\V0\Authorize;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'clientId',
        'redirectUrl',
    ];

    protected const bool USES_WIRE_ATTRIBUTES = false;

    public string $clientId;
    public ?string $login_hint;
    public string $redirectUrl;
    public ?string $state;

    public function __construct(string $clientId, string $redirectUrl, string|null|\SDKGenerator\Runtime\Omitted $login_hint = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $state = \SDKGenerator\Runtime\Omitted::Value)
    {
        $this->clientId = $clientId;
        if ($login_hint !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->login_hint = $login_hint;
        }
        $this->redirectUrl = $redirectUrl;
        if ($state !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->state = $state;
        }
        $this->validateLevel('request');
    }
}
