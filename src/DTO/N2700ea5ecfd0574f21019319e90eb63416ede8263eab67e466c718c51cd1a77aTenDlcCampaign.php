<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTenDlcCampaignMessageTypes,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTenDlcCampaignNumberPreviews,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTenDlcCampaignUseCases, Strings
};
use \InfobipSDK\Enums\{
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aCampaignStage,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aCampaignType,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPolicyType
};
use \SDKRuntime\Attributes\{Items, Length, Pattern, RequestOnly, Required, ResponseOnly, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"messageTypes":{"uniqueItems":true},"numberKeys":{"uniqueItems":true},"numbers":{"uniqueItems":true},"useCases":{"uniqueItems":true}}}')]
final class N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTenDlcCampaign extends DTO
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

    public bool $ageGated;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aAppealData $appealData;

    public string $brandId;

    #[ResponseOnly]
    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aBrandPreview $brandPreview;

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
    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTenDlcCampaignMessageTypes $messageTypes;

    #[Items(min: 0, max: 5)]
    public Strings $mmsSampleFiles;

    #[Items(min: 0, max: 49)]
    public Strings $numberKeys;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aNumberPool $numberPool;

    #[ResponseOnly]
    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTenDlcCampaignNumberPreviews $numberPreviews;

    #[RequestOnly, Items(min: 0, max: 49)]
    public Strings $numbers;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aOptIns $optIns;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPolicyType $policy;

    #[Length(min: 40, max: 500)]
    public string $programSummary;

    #[Length(min: 20, max: 320)]
    public string $stopMessage;

    #[Items(min: 0, max: 5)]
    public Strings $supportingDocuments;

    #[Pattern(''), Length(min: 11, max: 255)]
    public string $termsAndConditionsUrl;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTenDlcCampaignUseCases $useCases;
}
