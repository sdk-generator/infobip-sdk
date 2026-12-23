<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeCampaignNumberPreviews, Strings
};
use \InfobipSDK\Enums\{
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aCampaignStage,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aCampaignType,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeMessageVolume,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeUseCase
};
use \SDKRuntime\Attributes\{Items, Length, Pattern, RequestOnly, Required, ResponseOnly, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"numberKeys":{"uniqueItems":true},"numbers":{"uniqueItems":true},"optInImageURLs":{"uniqueItems":true}}}')]
final class N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeCampaign extends DTO
{
    public string $applicationId;

    #[ResponseOnly]
    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aCampaignFeedback $campaignFeedback;

    #[ResponseOnly]
    public string $createdDate;

    public string $entityId;

    #[ResponseOnly]
    public string $id;

    #[ResponseOnly]
    public string $lastModifiedDate;

    #[Required, Pattern('[A-Za-z0-9_ ]*'), Length(min: 1, max: 30)]
    public string $name;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPriorityInfo $priority;

    #[Length(min: 0, max: 50)]
    public string $referenceId;

    #[ResponseOnly]
    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aCampaignStage $stage;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aCampaignType $type;

    #[Length(min: 0, max: 500)]
    public string $additionalInformation;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aAppealData $appealData;

    public string $brandId;

    #[ResponseOnly]
    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandPreview $brandPreview;

    public string $campaignVerifyToken;

    #[Length(min: 1, max: 255)]
    public string $customerCareEmail;

    #[Length(min: 0, max: 1000)]
    public string $exampleMessage;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeMessageVolume $messageVolume;

    #[Items(min: 1, max: 25)]
    public Strings $numberKeys;

    #[ResponseOnly]
    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeCampaignNumberPreviews $numberPreviews;

    #[RequestOnly]
    public Strings $numbers;

    public Strings $optInImageURLs;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aOptIns $optIns;

    #[Pattern('')]
    public string $privacyPolicyUrl;

    #[Length(min: 0, max: 500)]
    public string $programSummary;

    #[Pattern('')]
    public string $termsAndConditionsUrl;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTollFreeUseCase $useCase;
}
