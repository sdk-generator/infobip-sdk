<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DeliveryReports7Results;
use \SDKRuntime\Models\DTO;

final class DeliveryReports7 extends DTO
{
    public DeliveryReports7Results $results;
}
