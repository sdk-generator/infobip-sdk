<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{Integers, Strings};
use \InfobipSDK\Collections\BillingUsageDataFilter\{Categories, Directions, SubCategories};
use \InfobipSDK\Collections\Billing\Resource1\Usage\Query\Post\PlatformArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class BillingUsageDataFilter extends DTO
{
    public Strings $accountKeys;

    public Integers $campaignIds;

    public Strings $campaignReferenceIds;

    public Categories $categories;

    public Strings $countryCodes;

    #[Required]
    public DateInterval $dateInterval;

    public Directions $directions;

    public PlatformArray $platforms;

    public Strings $senderTypes;

    public Strings $senders;

    public SubCategories $subCategories;

    public Strings $templateIds;

    public Strings $trafficTypes;
}
