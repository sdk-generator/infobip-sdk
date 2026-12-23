<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    LegalEntityType, N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandStage,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandType,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBusinessRegistrationType
};
use \SDKRuntime\Attributes\{Length, Pattern, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeBrand extends DTO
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

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandStage $stage;

    #[Required]
    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandType $type;

    #[Required, Pattern(''), Length(min: 11, max: 100)]
    public string $website;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aAddress $address;

    #[Length(min: 1, max: 100)]
    public string $businessContactFirstName;

    #[Length(min: 1, max: 100)]
    public string $businessContactLastName;

    #[Length(min: 0, max: 500)]
    public string $businessDBA;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBusinessRegistrationType $businessRegistrationType;

    #[Length(min: 1, max: 2)]
    public string $countryCode;

    public LegalEntityType $legalEntityType;

    #[Length(min: 1, max: 255)]
    public string $legalName;

    #[Length(min: 0, max: 50)]
    public string $referenceId;

    public string $supportEmail;

    #[Pattern('\\+?[1-9]\\d{1,14}'), Length(min: 3, max: 16)]
    public string $supportPhone;

    #[Length(min: 0, max: 50)]
    public string $taxId;

    #[Length(min: 1, max: 2)]
    public string $taxIdIssuingCountry;
}
