<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Ccaas\Resource1\WorkingHours\ByWorkingHoursId\Holiday;

final class ById extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'id',
        'workingHoursId',
    ];

    protected const array VALIDATION = [
        'id' => [
            'minLength' => 1,
        ],
        'workingHoursId' => [
            'minLength' => 1,
        ],
    ];

    public string $id {
        set {
            $this->assigning('id', $value);
            $this->id = $value;
        }
    }
    public string $workingHoursId {
        set {
            $this->assigning('workingHoursId', $value);
            $this->workingHoursId = $value;
        }
    }

    public function __construct(string $id, string $workingHoursId)
    {
        $this->id = $id;
        $this->workingHoursId = $workingHoursId;
        $this->validateLevel('request');
    }
}
