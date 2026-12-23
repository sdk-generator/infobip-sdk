<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SeenReports2Results;
use \SDKRuntime\Models\DTO;

final class SeenReports2 extends DTO
{
    public SeenReports2Results $results;
}
