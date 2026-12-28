<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\PegasusProviderTrunkType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TwilioProvider extends DTO
{
    public PegasusProviderTrunkType $type;

    #[Required]
    public string $accountSid;

    #[Required]
    public Strings $sipDomains;
}
