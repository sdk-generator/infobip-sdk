<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N707907921d4508c2925eddc2449f10db322ecc083be424f87c50fe97ccd8be40;

/**
 * ConnectRequest
 */
final class ConnectRequest extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'callIds',
    ];

    protected const array VALIDATION = [
        'callIds' => [
            'uniqueItems' => true,
        ],
    ];

    /**
     * IDs of the calls to connect.
     */
    public \TypedArray\StringArray $callIds {
        set {
            $this->assigning('callIds', $value);
            $this->callIds = $value;
        }
    }
    public \InfobipSDK\DTOs\N707907921d4508c2925eddc2449f10db322ecc083be424f87c50fe97ccd8be40\ActionConferenceRequest $conferenceRequest;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'callIds' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->callIds = $list : parent::assignMember($name, $value),
            'conferenceRequest' => $value instanceof \stdClass ? $this->conferenceRequest = new \InfobipSDK\DTOs\N707907921d4508c2925eddc2449f10db322ecc083be424f87c50fe97ccd8be40\ActionConferenceRequest($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
