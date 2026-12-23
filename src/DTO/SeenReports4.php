<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\SeenReports4Results;
use \SDKRuntime\Models\DTO;

final class SeenReports4 extends DTO
{
    public SeenReports4Results $results;
}
