<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DeliveryReports17Results;
use \SDKRuntime\Models\DTO;

final class DeliveryReports17 extends DTO
{
    public DeliveryReports17Results $results;
}
