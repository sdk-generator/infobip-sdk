<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\{
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandStage,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandType,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aStockExchange,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aVertical
};
use \SDKRuntime\Attributes\{Discriminator, Length, Pattern, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPublicCompanyBrand extends DTO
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

    #[Discriminator('type', ['DUNS' => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aDataUniversalNumberingSystemNumber::class, 'GIIN' => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aGlobalIntermediaryIdentificationNumber::class, 'LEI' => N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aLegalEntityIdentifier::class])]
    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aDataUniversalNumberingSystemNumber|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aGlobalIntermediaryIdentificationNumber|N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aLegalEntityIdentifier $alternateBusinessId;

    #[Length(min: 5, max: 100)]
    public string $businessContactEmail;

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

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aStockExchange $stockExchange;

    #[Length(min: 1, max: 10)]
    public string $stockSymbol;

    public string $supportEmail;

    #[Pattern('\\+?[1-9]\\d{1,14}'), Length(min: 3, max: 16)]
    public string $supportPhone;

    #[Length(min: 0, max: 50)]
    public string $taxId;

    #[Length(min: 1, max: 2)]
    public string $taxIdIssuingCountry;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aVertical $vertical;
}
