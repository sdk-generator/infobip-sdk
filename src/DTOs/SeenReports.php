<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SeenReportsResults;
use \SDKRuntime\Models\DTO;

final class SeenReports extends DTO
{
    public SeenReportsResults $results;
}
