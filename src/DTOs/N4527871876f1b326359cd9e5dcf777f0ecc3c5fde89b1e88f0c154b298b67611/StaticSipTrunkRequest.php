<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611;

/**
 * StaticSipTrunkRequest
 */
final class StaticSipTrunkRequest extends \InfobipSDK\DTOs\N6423f137d264daaaab4ca521d6dfeb19cab29b6b25c3d2da0c1c3fb475a5e829\SipTrunkRequest
{
    public const array REQUIRED_FIELDS = [
        'billingPackage',
        'channelLimit',
        'name',
    ];

    protected const array VALIDATION = [
        'channelLimit' => [
            'maximum' => 1000,
            'format' => 'int32',
        ],
        'name' => [
            'minLength' => 0,
            'maxLength' => 128,
        ],
    ];

    protected const string ADDITIONAL_PROPERTIES_TYPE = 'mixed';
    protected const bool ADDITIONAL_PROPERTIES_NULLABLE = false;

    public \InfobipSDK\Enums\AnonymizationTypeEnum $anonymization;
    /**
     * List of audio codecs supported by a SIP trunk.
     */
    public \InfobipSDK\Collections\AudioCodecEnumArray $codecs;
    /**
     * List of SIP trunk destination hosts. If empty, source host list must not be empty. Destination hosts can be sent in 3 formats: IP address with port, domain name with port or domain name without port. The port must fall in the range 1025-65535 or be 0 for SRV lookup.
     */
    public \TypedArray\StringArray $destinationHosts;
    public \InfobipSDK\Enums\DtmfTypeEnum $dtmf;
    public \InfobipSDK\Enums\FaxTypeEnum $fax;
    public \InfobipSDK\Enums\NumberPresentationFormatEnum $numberFormat;
    public \InfobipSDK\DTOs\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611\SipOptions $sipOptions;
    /**
     * List of SIP trunk source hosts. If empty, destination host list must not be empty. Source hosts can be sent in 2 formats: IP address without port or domain without port.
     */
    public \TypedArray\StringArray $sourceHosts;
    public \InfobipSDK\Enums\SelectionStrategyEnum $strategy;
    /**
     * Indicates whether communication is secured by the TLS protocol.
     */
    public bool $tls;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'anonymization' => is_string($value) ? $this->anonymization = \InfobipSDK\Enums\AnonymizationTypeEnum::from($value) : parent::assignMember($name, $value),
            'destinationHosts' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->destinationHosts = $list : parent::assignMember($name, $value),
            'dtmf' => is_string($value) ? $this->dtmf = \InfobipSDK\Enums\DtmfTypeEnum::from($value) : parent::assignMember($name, $value),
            'fax' => is_string($value) ? $this->fax = \InfobipSDK\Enums\FaxTypeEnum::from($value) : parent::assignMember($name, $value),
            'numberFormat' => is_string($value) ? $this->numberFormat = \InfobipSDK\Enums\NumberPresentationFormatEnum::from($value) : parent::assignMember($name, $value),
            'sipOptions' => $value instanceof \stdClass ? $this->sipOptions = new \InfobipSDK\DTOs\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611\SipOptions($value) : parent::assignMember($name, $value),
            'sourceHosts' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->sourceHosts = $list : parent::assignMember($name, $value),
            'strategy' => is_string($value) ? $this->strategy = \InfobipSDK\Enums\SelectionStrategyEnum::from($value) : parent::assignMember($name, $value),
            'tls' => is_bool($value) ? $this->tls = $value : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}
