<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\DeliveryReports11Results;
use \SDKRuntime\Models\DTO;

final class DeliveryReports11 extends DTO
{
    public DeliveryReports11Results $results;
}
