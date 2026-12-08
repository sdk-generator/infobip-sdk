<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Whatsapp\Resource1\Senders\Quality;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'senders',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'senders' => 'senders',
        ],
    ];

    protected const array SERIALIZATION = [
        'senders' => 'multi',
    ];

    protected const array VALIDATION = [
        'senders' => [
            'minItems' => 1,
            'maxItems' => 100,
            'items' => [
                'type' => 'string',
                'rules' => [],
            ],
        ],
    ];

    /** @var list<string> */
    public array $senders;

    /**
     * @param list<string> $senders
     */
    public function __construct(array $senders)
    {
        $this->senders = $senders;
        $this->validateLevel('request');
    }
}
