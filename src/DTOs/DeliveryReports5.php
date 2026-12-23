<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DeliveryReports5Results;
use \SDKRuntime\Models\DTO;

final class DeliveryReports5 extends DTO
{
    public DeliveryReports5Results $results;
}
