<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DeliveryReports4Results;
use \SDKRuntime\Models\DTO;

final class DeliveryReports4 extends DTO
{
    public DeliveryReports4Results $results;
}
