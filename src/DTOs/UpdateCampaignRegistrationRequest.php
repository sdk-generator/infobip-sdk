<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Items, RequestOnly, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"numberKeys":{"uniqueItems":true},"numbers":{"uniqueItems":true}}}')]
final class UpdateCampaignRegistrationRequest extends DTO
{
    #[Items(min: 0, max: 5000)]
    public Strings $numberKeys;

    #[RequestOnly, Items(min: 0, max: 5000)]
    public Strings $numbers;
}
