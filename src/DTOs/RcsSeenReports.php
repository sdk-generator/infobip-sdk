<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RcsSeenReportsResults;
use \SDKRuntime\Models\DTO;

final class RcsSeenReports extends DTO
{
    public RcsSeenReportsResults $results;
}
