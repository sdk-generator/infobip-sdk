<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{
    AggregateDataFilterChannelCodes, AggregateDataFilterDirections, AggregateDataFilterErrorGroups,
    AggregateDataFilterPlatforms, AggregateDataFilterStatusGroups, AggregateDataFilterTimeToAnswer,
    AggregateDataFilterTimeToClickFromDelivered, AggregateDataFilterTimeToClickFromSeen,
    AggregateDataFilterTimeToDeliver, AggregateDataFilterTimeToOpenFromDelivered,
    AggregateDataFilterTimeToSeenFromDelivered, Integers, Strings
};
use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"accountKeys":{"uniqueItems":true},"campaignReferenceIds":{"uniqueItems":true},"capabilities":{"uniqueItems":true},"channelCodes":{"uniqueItems":true},"communicationIds":{"uniqueItems":true},"countryIds":{"uniqueItems":true},"directions":{"uniqueItems":true},"errorCodes":{"uniqueItems":true},"errorGroups":{"uniqueItems":true},"interactionTypes":{"uniqueItems":true},"networkIds":{"uniqueItems":true},"platforms":{"uniqueItems":true},"senderTypes":{"uniqueItems":true},"senders":{"uniqueItems":true},"statusGroups":{"uniqueItems":true},"statuses":{"uniqueItems":true},"timeToAnswer":{"uniqueItems":true},"timeToClickFromDelivered":{"uniqueItems":true},"timeToClickFromSeen":{"uniqueItems":true},"timeToDeliver":{"uniqueItems":true},"timeToOpenFromDelivered":{"uniqueItems":true},"timeToSeenFromDelivered":{"uniqueItems":true},"trafficTypes":{"uniqueItems":true}}}')]
final class AggregateDataFilter extends DTO
{
    public Strings $accountKeys;

    public string $applicationId;

    public Strings $campaignReferenceIds;

    public Strings $capabilities;

    #[Required]
    public AggregateDataFilterChannelCodes $channelCodes;

    public Integers $communicationIds;

    public Integers $countryIds;

    public AggregateDataFilterDirections $directions;

    public string $entityId;

    public Strings $errorCodes;

    public AggregateDataFilterErrorGroups $errorGroups;

    public bool $includeSubaccounts;

    public Strings $interactionTypes;

    public Integers $networkIds;

    public AggregateDataFilterPlatforms $platforms;

    public Strings $senderTypes;

    public Strings $senders;

    #[Required]
    public string $sentSince;

    #[Required]
    public string $sentUntil;

    public AggregateDataFilterStatusGroups $statusGroups;

    public Strings $statuses;

    public AggregateDataFilterTimeToAnswer $timeToAnswer;

    public AggregateDataFilterTimeToClickFromDelivered $timeToClickFromDelivered;

    public AggregateDataFilterTimeToClickFromSeen $timeToClickFromSeen;

    public AggregateDataFilterTimeToDeliver $timeToDeliver;

    public AggregateDataFilterTimeToOpenFromDelivered $timeToOpenFromDelivered;

    public AggregateDataFilterTimeToSeenFromDelivered $timeToSeenFromDelivered;

    public Strings $trafficTypes;
}
