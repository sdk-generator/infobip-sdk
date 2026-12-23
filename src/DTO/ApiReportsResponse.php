<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\ApiReportsResponseResults;
use \SDKRuntime\Models\DTO;

final class ApiReportsResponse extends DTO
{
    public ApiReportsResponseResults $results;
}
