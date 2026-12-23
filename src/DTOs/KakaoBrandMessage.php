<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{KakaoBrandMessageCriteria, KakaoBrandMessageEvents, Strings};
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class KakaoBrandMessage extends DTO
{
    #[Items(min: 0, max: 255)]
    public KakaoBrandMessageCriteria $criteria;

    #[Required, Items(min: 0, max: 255)]
    public KakaoBrandMessageEvents $events;

    #[Items(min: 0, max: 255)]
    public Strings $keywords;

    #[Length(min: 1, max: 255)]
    public string $name;

    #[Required]
    public Profile $profile;

    #[Items(min: 0, max: 255)]
    public Strings $resources;

    #[Length(min: 0, max: 255)]
    public string $subscriptionGroupId;

    #[Items(min: 0, max: 255)]
    public Strings $users;
}
