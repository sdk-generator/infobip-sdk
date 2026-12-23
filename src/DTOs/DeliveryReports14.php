<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DeliveryReports14Results;
use \SDKRuntime\Models\DTO;

final class DeliveryReports14 extends DTO
{
    public DeliveryReports14Results $results;
}
