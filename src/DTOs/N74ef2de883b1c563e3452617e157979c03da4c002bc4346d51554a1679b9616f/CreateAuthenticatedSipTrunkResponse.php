<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616f;

/**
 * CreateAuthenticatedSipTrunkResponse
 */
final class CreateAuthenticatedSipTrunkResponse extends \InfobipSDK\DTOs\N74ef2de883b1c563e3452617e157979c03da4c002bc4346d51554a1679b9616f\CreateSipTrunkResponse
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
    public \InfobipSDK\DTOs\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611\SipTrunkAuthenticationWithCredentials $authentication;
    /**
     * List of audio codecs supported by a SIP trunk.
     */
    public \InfobipSDK\Collections\AudioCodecEnumArray $codecs;
    public \InfobipSDK\Enums\DtmfTypeEnum $dtmf;
    public \InfobipSDK\Enums\FaxTypeEnum $fax;
    public \InfobipSDK\Enums\NumberPresentationFormatEnum $numberFormat;
    /**
     * Indicates whether TLS is enforced. Always enabled for authenticated SIP trunks.
     */
    public bool $tls;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'anonymization' => is_string($value) ? $this->anonymization = \InfobipSDK\Enums\AnonymizationTypeEnum::from($value) : parent::assignMember($name, $value),
            'authentication' => $value instanceof \stdClass ? $this->authentication = new \InfobipSDK\DTOs\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611\SipTrunkAuthenticationWithCredentials($value) : parent::assignMember($name, $value),
            'dtmf' => is_string($value) ? $this->dtmf = \InfobipSDK\Enums\DtmfTypeEnum::from($value) : parent::assignMember($name, $value),
            'fax' => is_string($value) ? $this->fax = \InfobipSDK\Enums\FaxTypeEnum::from($value) : parent::assignMember($name, $value),
            'numberFormat' => is_string($value) ? $this->numberFormat = \InfobipSDK\Enums\NumberPresentationFormatEnum::from($value) : parent::assignMember($name, $value),
            'tls' => is_bool($value) ? $this->tls = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
