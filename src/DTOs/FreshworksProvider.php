<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\PegasusProviderTrunkType;
use \SDKRuntime\Models\DTO;

final class FreshworksProvider extends DTO
{
    public PegasusProviderTrunkType $type;

    public string $accountSid;

    public string $sipDomain;
}
