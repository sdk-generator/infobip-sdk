<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{Strings, Subscription2Criteria, Subscription2Events};
use \SDKRuntime\Models\DTO;

final class Subscription2 extends DTO
{
    public Subscription2Criteria $criteria;

    public Subscription2Events $events;

    public Strings $keywords;

    public string $name;

    public Profile2 $profile;

    public Strings $resources;

    public string $subscriptionGroupId;

    public string $subscriptionId;

    public Strings $users;
}
