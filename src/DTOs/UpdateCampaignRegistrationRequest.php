<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Length, RequestOnly};
use \SDKRuntime\Models\DTO;

final class UpdateCampaignRegistrationRequest extends DTO
{
    #[Length(min: 0, max: 5000)]
    public Strings $numberKeys;

    #[RequestOnly, Length(min: 0, max: 5000)]
    public Strings $numbers;
}
