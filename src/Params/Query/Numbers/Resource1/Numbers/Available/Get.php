<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Numbers\Resource1\Numbers\Available;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array OPERATION_FIELDS = [
        'query' => [
            'capabilities' => 'capabilities',
            'country' => 'country',
            'lata' => 'lata',
            'limit' => 'limit',
            'npa' => 'npa',
            'number' => 'number',
            'nxx' => 'nxx',
            'rateCenter' => 'rateCenter',
            'state' => 'state',
        ],
    ];

    protected const array SERIALIZATION = [
        'capabilities' => 'multi',
    ];

    protected const array VALIDATION = [
        'capabilities' => [
            'items' => [
                'type' => 'string',
                'rules' => [
                    'enum' => [
                        'MMS',
                        'SMS',
                        'VOICE',
                        'WHATSAPP',
                        'WHATSAPP_VOICE',
                    ],
                ],
            ],
        ],
        'country' => [
            'pattern' => '^[A-Z]{2}$',
        ],
        'lata' => [
            'minimum' => 100,
            'maximum' => 99999,
            'format' => 'int32',
        ],
        'limit' => [
            'minimum' => 1,
            'format' => 'int32',
        ],
        'npa' => [
            'minimum' => 200,
            'maximum' => 999,
            'format' => 'int32',
        ],
        'nxx' => [
            'minimum' => 200,
            'maximum' => 999,
            'format' => 'int32',
        ],
        'rateCenter' => [
            'minLength' => 3,
            'maxLength' => 10,
        ],
        'state' => [
            'minLength' => 2,
            'maxLength' => 2,
        ],
    ];

    /** @var list<string>|null */
    public ?array $capabilities;
    public ?string $country {
        set {
            $this->assigning('country', $value);
            $this->country = $value;
        }
    }
    public ?int $lata {
        set {
            $this->assigning('lata', $value);
            $this->lata = $value;
        }
    }
    public ?int $limit {
        set {
            $this->assigning('limit', $value);
            $this->limit = $value;
        }
    }
    public ?int $npa {
        set {
            $this->assigning('npa', $value);
            $this->npa = $value;
        }
    }
    public ?string $number;
    public ?int $nxx {
        set {
            $this->assigning('nxx', $value);
            $this->nxx = $value;
        }
    }
    public ?string $rateCenter {
        set {
            $this->assigning('rateCenter', $value);
            $this->rateCenter = $value;
        }
    }
    public ?string $state {
        set {
            $this->assigning('state', $value);
            $this->state = $value;
        }
    }

    /**
     * @param list<string>|null|\SDKGenerator\Runtime\Omitted $capabilities
     */
    public function __construct(array|null|\SDKGenerator\Runtime\Omitted $capabilities = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $country = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $lata = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $limit = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $npa = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $number = \SDKGenerator\Runtime\Omitted::Value, int|null|\SDKGenerator\Runtime\Omitted $nxx = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $rateCenter = \SDKGenerator\Runtime\Omitted::Value, string|null|\SDKGenerator\Runtime\Omitted $state = \SDKGenerator\Runtime\Omitted::Value)
    {
        if ($capabilities !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->capabilities = $capabilities;
        }
        if ($country !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->country = $country;
        }
        if ($lata !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->lata = $lata;
        }
        if ($limit !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->limit = $limit;
        }
        if ($npa !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->npa = $npa;
        }
        if ($number !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->number = $number;
        }
        if ($nxx !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->nxx = $nxx;
        }
        if ($rateCenter !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->rateCenter = $rateCenter;
        }
        if ($state !== \SDKGenerator\Runtime\Omitted::Value) {
            $this->state = $state;
        }
        $this->validateLevel('request');
    }
}
