<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\HiyaReputationListResponseResults;
use \SDKRuntime\Models\DTO;

final class HiyaReputationListResponse extends DTO
{
    public HiyaReputationListResponseResults $results;
}
