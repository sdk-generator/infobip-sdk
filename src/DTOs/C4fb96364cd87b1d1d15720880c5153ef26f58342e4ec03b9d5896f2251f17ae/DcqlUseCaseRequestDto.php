<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17ae;

/**
 * DcqlUseCaseRequestDto
 */
final class DcqlUseCaseRequestDto extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'carrierIds',
        'nonce',
    ];

    protected const array VALIDATION = [
        'carrierIds' => [
            'items' => [
                'type' => 'int',
                'rules' => [
                    'format' => 'int32',
                ],
            ],
        ],
    ];

    /**
     * Array of Android canonical carrier IDs.
     * Example: [123,456]
     */
    public \TypedArray\IntegerArray $carrierIds {
        set {
            $this->assigning('carrierIds', $value);
            $this->carrierIds = $value;
        }
    }
    /**
     * A single-use, client generated value. The client keeps it and uses it to correlate the eventual response. Infobip embeds this same value in the credential_authorization_jwt payload.
     *
     * Example: "2307e608-e619-4df5-a460-a99b4446f3f0"
     */
    public string $nonce;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'carrierIds' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\IntegerArray::class, 'int')) !== null ? $this->carrierIds = $list : parent::assignMember($name, $value),
            'nonce' => is_string($value) ? $this->nonce = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
