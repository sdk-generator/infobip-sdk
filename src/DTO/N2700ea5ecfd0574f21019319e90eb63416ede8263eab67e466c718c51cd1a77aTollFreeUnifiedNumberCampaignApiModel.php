<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeUnifiedNumberCampaignApe9ac2df07c90c758,
    Strings
};
use \InfobipSDK\Enums\{
    LegalEntityType, N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBusinessRegistrationType,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aCampaignStage,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeMessageVolume,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeUseCase, Type6
};
use \SDKRuntime\Attributes\{Items, Length, Pattern, RequestOnly, Required, ResponseOnly, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"numberKeys":{"uniqueItems":true},"numbers":{"uniqueItems":true},"optInImageURLs":{"uniqueItems":true}}}')]
final class N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeUnifiedNumberCampaignApiModel extends DTO
{
    #[Length(min: 0, max: 500)]
    public string $additionalInformation;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aAddress $address;

    public string $applicationId;

    #[Required, Length(min: 1, max: 100)]
    public string $businessContactFirstName;

    #[Required, Length(min: 1, max: 100)]
    public string $businessContactLastName;

    #[Length(min: 0, max: 500)]
    public string $businessDBA;

    #[Length(min: 0, max: 500)]
    public string $businessName;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBusinessRegistrationType $businessRegistrationType;

    #[Required, Length(min: 0, max: 500)]
    public string $businessWebsite;

    #[ResponseOnly]
    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aCampaignFeedback $campaignFeedback;

    public string $campaignVerifyToken;

    #[Length(min: 1, max: 2)]
    public string $countryCode;

    #[ResponseOnly]
    public string $createdDate;

    #[Length(min: 1, max: 255)]
    public string $customerCareEmail;

    public string $entityId;

    #[Required, Length(min: 0, max: 1000)]
    public string $exampleMessage;

    #[ResponseOnly]
    public string $id;

    #[ResponseOnly]
    public string $lastModifiedDate;

    #[Required]
    public LegalEntityType $legalEntityType;

    #[Required, Length(min: 1, max: 255)]
    public string $legalName;

    #[Required]
    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeMessageVolume $messageVolume;

    #[Required, Pattern('[A-Za-z0-9_ ]*'), Length(min: 1, max: 30)]
    public string $name;

    #[RequestOnly, Items(min: 1, max: 25)]
    public Strings $numberKeys;

    #[ResponseOnly]
    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeUnifiedNumberCampaignApe9ac2df07c90c758 $numberPreviews;

    #[RequestOnly]
    public Strings $numbers;

    #[Required, Items(min: 1)]
    public Strings $optInImageURLs;

    #[Required]
    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aOptIns $optIns;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPriorityInfo $priority;

    #[RequestOnly]
    public string $priorityId;

    #[Pattern('')]
    public string $privacyPolicyUrl;

    #[Required, Length(min: 0, max: 500)]
    public string $programSummary;

    #[Length(min: 0, max: 50)]
    public string $referenceId;

    #[ResponseOnly]
    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aCampaignStage $stage;

    #[Required, Length(min: 1)]
    public string $supportEmail;

    #[Required, Pattern('\\+?[1-9]\\d{1,14}'), Length(min: 3, max: 16)]
    public string $supportPhone;

    #[Length(min: 0, max: 50)]
    public string $taxId;

    #[Length(min: 1, max: 2)]
    public string $taxIdIssuingCountry;

    #[Pattern('')]
    public string $termsAndConditionsUrl;

    public Type6 $type;

    #[Required]
    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeUseCase $useCase;
}
