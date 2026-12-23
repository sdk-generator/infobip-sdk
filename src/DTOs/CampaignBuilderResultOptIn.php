<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\CampaignBuilderOptInMethod;
use \SDKRuntime\Models\DTO;

final class CampaignBuilderResultOptIn extends DTO
{
    public string $description;

    public string $disclaimer;

    public CampaignBuilderOptInMethod $optInMethod;

    public Strings $restrictions;

    public Strings $rules;
}
