<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SipCriteriaHeaders;
use \InfobipSDK\Enums\CriteriaType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SipCriteria extends DTO
{
    #[Required]
    public CriteriaType $type;

    public SipCriteriaHeaders $headers;

    public string $sipTrunkId;

    public string $username;
}
