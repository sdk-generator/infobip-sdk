<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{Email3Criteria, Email3Events, Strings};
use \SDKRuntime\Attributes\{Items, Length, Required};
use \SDKRuntime\Models\DTO;

final class Email3 extends DTO
{
    #[Items(min: 0, max: 255)]
    public Email3Criteria $criteria;

    #[Required, Items(min: 0, max: 255)]
    public Email3Events $events;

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
