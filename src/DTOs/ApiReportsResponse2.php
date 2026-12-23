<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ApiReportsResponse2Results;
use \SDKRuntime\Models\DTO;

final class ApiReportsResponse2 extends DTO
{
    public ApiReportsResponse2Results $results;
}
