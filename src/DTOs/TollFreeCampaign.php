<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{Strings, TollFreeCampaignNumberPreviews};
use \InfobipSDK\Enums\{CampaignStage, CampaignType, TollFreeMessageVolume, TollFreeUseCase};
use \SDKRuntime\Attributes\{Items, Length, Pattern, RequestOnly, Required, ResponseOnly, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"numberKeys":{"uniqueItems":true},"numbers":{"uniqueItems":true},"optInImageURLs":{"uniqueItems":true}}}')]
final class TollFreeCampaign extends DTO
{
    public string $applicationId;

    #[ResponseOnly]
    public CampaignFeedback $campaignFeedback;

    #[ResponseOnly]
    public string $createdDate;

    public string $entityId;

    #[ResponseOnly]
    public string $id;

    #[ResponseOnly]
    public string $lastModifiedDate;

    #[Required, Pattern('[A-Za-z0-9_ ]*'), Length(min: 1, max: 30)]
    public string $name;

    public PriorityInfo $priority;

    #[Length(min: 0, max: 50)]
    public string $referenceId;

    #[ResponseOnly]
    public CampaignStage $stage;

    public CampaignType $type;

    #[Length(min: 0, max: 500)]
    public string $additionalInformation;

    public AppealData $appealData;

    public string $brandId;

    #[ResponseOnly]
    public BrandPreview $brandPreview;

    public string $campaignVerifyToken;

    #[Length(min: 1, max: 255)]
    public string $customerCareEmail;

    #[Length(min: 0, max: 1000)]
    public string $exampleMessage;

    public TollFreeMessageVolume $messageVolume;

    #[Items(min: 1, max: 25)]
    public Strings $numberKeys;

    #[ResponseOnly]
    public TollFreeCampaignNumberPreviews $numberPreviews;

    #[RequestOnly]
    public Strings $numbers;

    public Strings $optInImageURLs;

    public OptIns $optIns;

    #[Pattern('')]
    public string $privacyPolicyUrl;

    #[Length(min: 0, max: 500)]
    public string $programSummary;

    #[Pattern('')]
    public string $termsAndConditionsUrl;

    public TollFreeUseCase $useCase;
}
