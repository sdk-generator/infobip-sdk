<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\NumberRegistration\Resource1\Brands\Get\Address;
use \InfobipSDK\Enums\{BrandStage, BrandType, Vertical};
use \SDKRuntime\Attributes\{Discriminator, Length, Pattern, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class NonProfitBrand extends DTO
{
    public string $applicationId;

    #[ResponseOnly]
    public string $createdDate;

    public string $entityId;

    #[ResponseOnly]
    public string $id;

    #[ResponseOnly]
    public string $lastModifiedDate;

    #[Required, Length(min: 1, max: 100)]
    public string $name;

    public BrandStage $stage;

    #[Required]
    public BrandType $type;

    #[Required, Pattern(''), Length(min: 11, max: 100)]
    public string $website;

    public Address $address;

    #[Discriminator('type', ['DUNS' => DataUniversalNumberingSystemNumber::class, 'GIIN' => GlobalIntermediaryIdentificationNumber::class, 'LEI' => LegalEntityIdentifier::class])]
    public DataUniversalNumberingSystemNumber|GlobalIntermediaryIdentificationNumber|LegalEntityIdentifier $alternateBusinessId;

    #[Length(min: 1, max: 100)]
    public string $businessContactFirstName;

    #[Length(min: 1, max: 100)]
    public string $businessContactLastName;

    #[Length(min: 0, max: 500)]
    public string $businessDBA;

    #[Length(min: 1, max: 2)]
    public string $countryCode;

    #[Length(min: 1, max: 255)]
    public string $legalName;

    #[Length(min: 0, max: 50)]
    public string $referenceId;

    public string $supportEmail;

    #[Pattern('\\+?[1-9]\\d{1,14}'), Length(min: 3, max: 16)]
    public string $supportPhone;

    #[ResponseOnly]
    public string $taxExemptStatus;

    #[Required, Length(min: 0, max: 50)]
    public string $taxId;

    #[Length(min: 1, max: 2)]
    public string $taxIdIssuingCountry;

    public Vertical $vertical;
}
