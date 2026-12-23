<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DeliveryReports3Results;
use \SDKRuntime\Models\DTO;

final class DeliveryReports3 extends DTO
{
    public DeliveryReports3Results $results;
}
