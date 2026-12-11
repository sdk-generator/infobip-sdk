<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616f;

/**
 * CreateRegisteredSipTrunkResponse
 */
final class CreateRegisteredSipTrunkResponse extends \InfobipSDK\DTOs\N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616f\CreateSipTrunkResponse
{
    public const array REQUIRED_FIELDS = [];

    protected const array VALIDATION = [
        'channelLimit' => [
            'format' => 'int32',
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \InfobipSDK\Enums\AnonymizationTypeEnum $anonymization;
    /**
     * List of audio codecs supported by a SIP trunk.
     */
    public \InfobipSDK\Collections\AudioCodecEnumArray $codecs;
    public \InfobipSDK\Enums\DtmfTypeEnum $dtmf;
    public \InfobipSDK\Enums\FaxTypeEnum $fax;
    /**
     * Enables an authentication challenge for each call.
     */
    public bool $inviteAuthentication;
    public \InfobipSDK\Enums\NumberPresentationFormatEnum $numberFormat;
    /**
     * Registration password.
     */
    public string $password;
    /**
     * Indicates whether communication is secured by the TLS protocol.
     */
    public bool $tls;
    /**
     * Registration username.
     */
    public string $username;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'anonymization' => is_string($value) ? $this->anonymization = \InfobipSDK\Enums\AnonymizationTypeEnum::from($value) : parent::assignMember($name, $value),
            'dtmf' => is_string($value) ? $this->dtmf = \InfobipSDK\Enums\DtmfTypeEnum::from($value) : parent::assignMember($name, $value),
            'fax' => is_string($value) ? $this->fax = \InfobipSDK\Enums\FaxTypeEnum::from($value) : parent::assignMember($name, $value),
            'inviteAuthentication' => is_bool($value) ? $this->inviteAuthentication = $value : parent::assignMember($name, $value),
            'numberFormat' => is_string($value) ? $this->numberFormat = \InfobipSDK\Enums\NumberPresentationFormatEnum::from($value) : parent::assignMember($name, $value),
            'password' => is_string($value) ? $this->password = $value : parent::assignMember($name, $value),
            'tls' => is_bool($value) ? $this->tls = $value : parent::assignMember($name, $value),
            'username' => is_string($value) ? $this->username = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
