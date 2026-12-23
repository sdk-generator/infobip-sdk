<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\PegasusProviderTrunkType;
use \SDKRuntime\Models\DTO;

final class TwilioProvider extends DTO
{
    public PegasusProviderTrunkType $type;

    public string $accountSid;

    public Strings $sipDomains;
}
