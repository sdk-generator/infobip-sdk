<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{ExternalTenDlcCampaignNumberPreviews, Strings};
use \InfobipSDK\Enums\{CampaignStage, CampaignType, PolicyType};
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required, ResponseOnly, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"numberKeys":{"uniqueItems":true},"numbers":{"uniqueItems":true}}}')]
final class ExternalTenDlcCampaign extends DTO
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

    #[Length(min: 0, max: 100)]
    public string $externalCampaignId;

    #[Items(min: 0, max: 49)]
    public Strings $numberKeys;

    public NumberPool $numberPool;

    #[ResponseOnly]
    public ExternalTenDlcCampaignNumberPreviews $numberPreviews;

    #[Items(min: 0, max: 49)]
    public Strings $numbers;

    public PolicyType $policy;
}
