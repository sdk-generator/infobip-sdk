<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{Strings, TollFreeUnifiedNumberCampaignApiModelNumberPreviews};
use \InfobipSDK\Enums\{
    BusinessRegistrationType, CampaignStage, TollFreeMessageVolume,
    TollFreeUnifiedNumberCampaignApiModelLegalEntityType, TollFreeUnifiedNumberCampaignApiModelType, TollFreeUseCase
};
use \SDKRuntime\Attributes\{Items, Length, Pattern, RequestOnly, Required, ResponseOnly, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"numberKeys":{"uniqueItems":true},"numbers":{"uniqueItems":true},"optInImageURLs":{"uniqueItems":true}}}')]
final class TollFreeUnifiedNumberCampaignApiModel extends DTO
{
    #[Length(min: 0, max: 500)]
    public string $additionalInformation;

    public Address2 $address;

    public string $applicationId;

    #[Required, Length(min: 1, max: 100)]
    public string $businessContactFirstName;

    #[Required, Length(min: 1, max: 100)]
    public string $businessContactLastName;

    #[Length(min: 0, max: 500)]
    public string $businessDBA;

    #[Length(min: 0, max: 500)]
    public string $businessName;

    public BusinessRegistrationType $businessRegistrationType;

    #[Required, Length(min: 0, max: 500)]
    public string $businessWebsite;

    #[ResponseOnly]
    public CampaignFeedback $campaignFeedback;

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
    public TollFreeUnifiedNumberCampaignApiModelLegalEntityType $legalEntityType;

    #[Required, Length(min: 1, max: 255)]
    public string $legalName;

    #[Required]
    public TollFreeMessageVolume $messageVolume;

    #[Required, Pattern('[A-Za-z0-9_ ]*'), Length(min: 1, max: 30)]
    public string $name;

    #[RequestOnly, Items(min: 1, max: 25)]
    public Strings $numberKeys;

    #[ResponseOnly]
    public TollFreeUnifiedNumberCampaignApiModelNumberPreviews $numberPreviews;

    #[RequestOnly]
    public Strings $numbers;

    #[Required, Items(min: 1)]
    public Strings $optInImageURLs;

    #[Required]
    public OptIns $optIns;

    public PriorityInfo $priority;

    #[RequestOnly]
    public string $priorityId;

    #[Pattern('')]
    public string $privacyPolicyUrl;

    #[Required, Length(min: 0, max: 500)]
    public string $programSummary;

    #[Length(min: 0, max: 50)]
    public string $referenceId;

    #[ResponseOnly]
    public CampaignStage $stage;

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

    public TollFreeUnifiedNumberCampaignApiModelType $type;

    #[Required]
    public TollFreeUseCase $useCase;
}
