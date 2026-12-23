<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DeliveryReports6Results;
use \SDKRuntime\Models\DTO;

final class DeliveryReports6 extends DTO
{
    public DeliveryReports6Results $results;
}
