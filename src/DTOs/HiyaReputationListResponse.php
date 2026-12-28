<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PublicReputationArray;
use \SDKRuntime\Models\DTO;

final class HiyaReputationListResponse extends DTO
{
    public PublicReputationArray $results;
}
