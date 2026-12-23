<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    Integers, N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataFilterChannelCodes,
    N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataFilterDirections,
    N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataFilterErrorGroups,
    N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataFilterPlatforms,
    N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataFilterStatusGroups,
    N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataFilterTimeToAnswer,
    N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataFilterTimeToClickFromDelivered,
    N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataFilterTimeToClickFromSeen,
    N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataFilterTimeToDeliver,
    N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataFilterTimeToOpenFromDelivered,
    N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataFilterTimeToSeenFromDelivered, Strings
};
use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"accountKeys":{"uniqueItems":true},"campaignReferenceIds":{"uniqueItems":true},"capabilities":{"uniqueItems":true},"channelCodes":{"uniqueItems":true},"communicationIds":{"uniqueItems":true},"countryIds":{"uniqueItems":true},"directions":{"uniqueItems":true},"errorCodes":{"uniqueItems":true},"errorGroups":{"uniqueItems":true},"interactionTypes":{"uniqueItems":true},"networkIds":{"uniqueItems":true},"platforms":{"uniqueItems":true},"senderTypes":{"uniqueItems":true},"senders":{"uniqueItems":true},"statusGroups":{"uniqueItems":true},"statuses":{"uniqueItems":true},"timeToAnswer":{"uniqueItems":true},"timeToClickFromDelivered":{"uniqueItems":true},"timeToClickFromSeen":{"uniqueItems":true},"timeToDeliver":{"uniqueItems":true},"timeToOpenFromDelivered":{"uniqueItems":true},"timeToSeenFromDelivered":{"uniqueItems":true},"trafficTypes":{"uniqueItems":true}}}')]
final class N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataFilter extends DTO
{
    public Strings $accountKeys;

    public string $applicationId;

    public Strings $campaignReferenceIds;

    public Strings $capabilities;

    #[Required]
    public N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataFilterChannelCodes $channelCodes;

    public Integers $communicationIds;

    public Integers $countryIds;

    public N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataFilterDirections $directions;

    public string $entityId;

    public Strings $errorCodes;

    public N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataFilterErrorGroups $errorGroups;

    public bool $includeSubaccounts;

    public Strings $interactionTypes;

    public Integers $networkIds;

    public N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataFilterPlatforms $platforms;

    public Strings $senderTypes;

    public Strings $senders;

    #[Required]
    public string $sentSince;

    #[Required]
    public string $sentUntil;

    public N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataFilterStatusGroups $statusGroups;

    public Strings $statuses;

    public N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataFilterTimeToAnswer $timeToAnswer;

    public N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataFilterTimeToClickFromDelivered $timeToClickFromDelivered;

    public N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataFilterTimeToClickFromSeen $timeToClickFromSeen;

    public N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataFilterTimeToDeliver $timeToDeliver;

    public N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataFilterTimeToOpenFromDelivered $timeToOpenFromDelivered;

    public N99c561addf74bb07fd67942658f68818323ce564cc5eef645d487517ca1425f2AggregateDataFilterTimeToSeenFromDelivered $timeToSeenFromDelivered;

    public Strings $trafficTypes;
}
