<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{Blocklist2Criteria, Blocklist2Events, Strings};
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class Blocklist2 extends DTO
{
    #[Items(min: 0, max: 255)]
    public Blocklist2Criteria $criteria;

    #[Required, Items(min: 0, max: 255)]
    public Blocklist2Events $events;

    #[Items(min: 0, max: 255)]
    public Strings $keywords;

    #[Length(min: 1, max: 255)]
    public string $name;

    #[Required]
    public Profile4 $profile;

    #[Items(min: 0, max: 255)]
    public Strings $resources;

    #[Length(min: 0, max: 255)]
    public string $subscriptionGroupId;

    #[Required, Length(min: 1, max: 255)]
    public string $subscriptionId;

    #[Items(min: 0, max: 255)]
    public Strings $users;
}
