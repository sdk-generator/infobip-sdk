<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\DeliveryReports12Results;
use \SDKRuntime\Models\DTO;

final class DeliveryReports12 extends DTO
{
    public DeliveryReports12Results $results;
}
