<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Items, RequestOnly, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"numberKeys":{"uniqueItems":true},"numbers":{"uniqueItems":true}}}')]
final class N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aUpdateCampaignRegistrationRequest extends DTO
{
    #[Items(min: 0, max: 5000)]
    public Strings $numberKeys;

    #[RequestOnly, Items(min: 0, max: 5000)]
    public Strings $numbers;
}
