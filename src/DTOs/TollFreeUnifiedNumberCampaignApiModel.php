<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{NumberPreviewArray, Strings};
use \InfobipSDK\DTOs\NumberRegistration\Resource1\Brands\Get\Address;
use \InfobipSDK\Enums\{
    BusinessRegistrationType, CampaignStage, TollFreeBrandLegalEntityType, TollFreeMessageVolume,
    TollFreeUnifiedNumberCampaignApiModelType, TollFreeUseCase
};
use \SDKRuntime\Attributes\{Length, Pattern, RequestOnly, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class TollFreeUnifiedNumberCampaignApiModel extends DTO
{
    #[Length(min: 0, max: 500)]
    public string $additionalInformation;

    public Address $address;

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
    public TollFreeBrandLegalEntityType $legalEntityType;

    #[Required, Length(min: 1, max: 255)]
    public string $legalName;

    #[Required]
    public TollFreeMessageVolume $messageVolume;

    #[Required, Pattern('[A-Za-z0-9_ ]*'), Length(min: 1, max: 30)]
    public string $name;

    #[RequestOnly, Length(min: 1, max: 25)]
    public Strings $numberKeys;

    #[ResponseOnly]
    public NumberPreviewArray $numberPreviews;

    #[RequestOnly]
    public Strings $numbers;

    #[Required, Length(min: 1)]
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
