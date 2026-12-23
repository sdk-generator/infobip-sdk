<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aExternalTenDlcCampaignNumberPreviews, Strings
};
use \InfobipSDK\Enums\{
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aCampaignStage,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aCampaignType,
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPolicyType
};
use \SDKRuntime\Attributes\{Items, Length, Pattern, Required, ResponseOnly, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"numberKeys":{"uniqueItems":true},"numbers":{"uniqueItems":true}}}')]
final class N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aExternalTenDlcCampaign extends DTO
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

    #[Length(min: 0, max: 100)]
    public string $externalCampaignId;

    #[Items(min: 0, max: 49)]
    public Strings $numberKeys;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aNumberPool $numberPool;

    #[ResponseOnly]
    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aExternalTenDlcCampaignNumberPreviews $numberPreviews;

    #[Items(min: 0, max: 49)]
    public Strings $numbers;

    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aPolicyType $policy;
}
