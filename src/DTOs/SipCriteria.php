<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SipHeaderArray;
use \InfobipSDK\Enums\CriteriaType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SipCriteria extends DTO
{
    #[Required]
    public CriteriaType $type;

    public SipHeaderArray $headers;

    public string $sipTrunkId;

    public string $username;
}
