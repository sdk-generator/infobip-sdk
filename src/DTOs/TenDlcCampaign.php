<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{NumberPreviewArray, Strings};
use \InfobipSDK\Collections\TenDlcCampaign\{MessageTypes, UseCases};
use \InfobipSDK\Enums\{CampaignStage, CampaignType, PolicyType};
use \SDKRuntime\Attributes\{Length, Pattern, RequestOnly, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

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

    #[Length(min: 0, max: 5)]
    public Strings $exampleMessages;

    #[ResponseOnly]
    public string $externalCampaignId;

    #[Length(min: 20, max: 320)]
    public string $helpMessage;

    #[Required]
    public bool $lowVolume;

    #[Required, Length(min: 1)]
    public MessageTypes $messageTypes;

    #[Length(min: 0, max: 5)]
    public Strings $mmsSampleFiles;

    #[Length(min: 0, max: 49)]
    public Strings $numberKeys;

    public NumberPool $numberPool;

    #[ResponseOnly]
    public NumberPreviewArray $numberPreviews;

    #[RequestOnly, Length(min: 0, max: 49)]
    public Strings $numbers;

    public OptIns $optIns;

    public PolicyType $policy;

    #[Length(min: 40, max: 500)]
    public string $programSummary;

    #[Length(min: 20, max: 320)]
    public string $stopMessage;

    #[Length(min: 0, max: 5)]
    public Strings $supportingDocuments;

    #[Pattern(''), Length(min: 11, max: 255)]
    public string $termsAndConditionsUrl;

    #[Required]
    public UseCases $useCases;
}
