<?php

declare(strict_types=1);

namespace InfobipSDK\Params\Query\Vocalize\Resource2\Scores\Stats;

final class Get extends \SDKGenerator\Runtime\QueryParams
{
    public const array REQUIRED_FIELDS = [
        'campaignId',
        'userId',
    ];
    public const array OPERATION_FIELDS = [
        'query' => [
            'campaignId' => 'campaignId',
            'userId' => 'userId',
        ],
    ];

    protected const array VALIDATION = [
        'userId' => [
            'minLength' => 1,
        ],
    ];

    public string $campaignId;
    public string $userId {
        set {
            $this->assigning('userId', $value);
            $this->userId = $value;
        }
    }

    public function __construct(string $campaignId, string $userId)
    {
        $this->campaignId = $campaignId;
        $this->userId = $userId;
        $this->validateLevel('request');
    }
}
