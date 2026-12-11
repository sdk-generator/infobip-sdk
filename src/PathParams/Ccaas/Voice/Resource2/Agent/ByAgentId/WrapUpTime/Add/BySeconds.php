<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Ccaas\Voice\Resource2\Agent\ByAgentId\WrapUpTime\Add;

final class BySeconds extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'agentId',
        'seconds',
    ];

    protected const array VALIDATION = [
        'seconds' => [
            'format' => 'int32',
        ],
    ];

    public string $agentId;
    public int $seconds {
        set {
            $this->assigning('seconds', $value);
            $this->seconds = $value;
        }
    }

    public function __construct(string $agentId, int $seconds)
    {
        $this->agentId = $agentId;
        $this->seconds = $seconds;
        $this->validateLevel('request');
    }
}
