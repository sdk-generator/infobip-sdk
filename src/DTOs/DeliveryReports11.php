<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DeliveryReports11Results;
use \SDKRuntime\Models\DTO;

final class DeliveryReports11 extends DTO
{
    public DeliveryReports11Results $results;
}
