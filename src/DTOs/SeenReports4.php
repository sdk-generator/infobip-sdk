<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SeenReports4Results;
use \SDKRuntime\Models\DTO;

final class SeenReports4 extends DTO
{
    public SeenReports4Results $results;
}
