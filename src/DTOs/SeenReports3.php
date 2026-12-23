<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SeenReports3Results;
use \SDKRuntime\Models\DTO;

final class SeenReports3 extends DTO
{
    public SeenReports3Results $results;
}
