<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{Integers, Strings, TimeSpanArray};
use \InfobipSDK\Collections\AggregateDataFilter\{ChannelCodes, Directions, ErrorGroups, StatusGroups};
use \InfobipSDK\Collections\Billing\Resource1\Usage\Query\Post\PlatformArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AggregateDataFilter extends DTO
{
    public Strings $accountKeys;

    public string $applicationId;

    public Strings $campaignReferenceIds;

    public Strings $capabilities;

    #[Required]
    public ChannelCodes $channelCodes;

    public Integers $communicationIds;

    public Integers $countryIds;

    public Directions $directions;

    public string $entityId;

    public Strings $errorCodes;

    public ErrorGroups $errorGroups;

    public bool $includeSubaccounts;

    public Strings $interactionTypes;

    public Integers $networkIds;

    public PlatformArray $platforms;

    public Strings $senderTypes;

    public Strings $senders;

    #[Required]
    public string $sentSince;

    #[Required]
    public string $sentUntil;

    public StatusGroups $statusGroups;

    public Strings $statuses;

    public TimeSpanArray $timeToAnswer;

    public TimeSpanArray $timeToClickFromDelivered;

    public TimeSpanArray $timeToClickFromSeen;

    public TimeSpanArray $timeToDeliver;

    public TimeSpanArray $timeToOpenFromDelivered;

    public TimeSpanArray $timeToSeenFromDelivered;

    public Strings $trafficTypes;
}
