<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{Strings, TenDlcCampaignMessageTypes, TenDlcCampaignNumberPreviews, TenDlcCampaignUseCases};
use \InfobipSDK\Enums\{CampaignStage, CampaignType, PolicyType};
use \SDKRuntime\Attributes\{Items, Length, Pattern, RequestOnly, Required, ResponseOnly, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"messageTypes":{"uniqueItems":true},"numberKeys":{"uniqueItems":true},"numbers":{"uniqueItems":true},"useCases":{"uniqueItems":true}}}')]
final class TenDlcCampaign extends DTO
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

    public bool $ageGated;

    public AppealData $appealData;

    public string $brandId;

    #[ResponseOnly]
    public BrandPreview $brandPreview;

    #[Length(min: 20, max: 320)]
    public string $confirmationMessage;

    #[Length(min: 1, max: 255)]
    public string $customerCareEmail;

    #[Pattern('\\+?[1-9]\\d{1,14}'), Length(min: 3, max: 16)]
    public string $customerCarePhone;

    public bool $directLending;

    public bool $embeddedLink;

    public bool $embeddedPhone;

    #[Items(min: 0, max: 5)]
    public Strings $exampleMessages;

    #[ResponseOnly]
    public string $externalCampaignId;

    #[Length(min: 20, max: 320)]
    public string $helpMessage;

    public bool $lowVolume;

    #[Items(min: 1)]
    public TenDlcCampaignMessageTypes $messageTypes;

    #[Items(min: 0, max: 5)]
    public Strings $mmsSampleFiles;

    #[Items(min: 0, max: 49)]
    public Strings $numberKeys;

    public NumberPool $numberPool;

    #[ResponseOnly]
    public TenDlcCampaignNumberPreviews $numberPreviews;

    #[RequestOnly, Items(min: 0, max: 49)]
    public Strings $numbers;

    public OptIns $optIns;

    public PolicyType $policy;

    #[Length(min: 40, max: 500)]
    public string $programSummary;

    #[Length(min: 20, max: 320)]
    public string $stopMessage;

    #[Items(min: 0, max: 5)]
    public Strings $supportingDocuments;

    #[Pattern(''), Length(min: 11, max: 255)]
    public string $termsAndConditionsUrl;

    public TenDlcCampaignUseCases $useCases;
}
