<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\DeliveryReportsResults;
use \SDKRuntime\Models\DTO;

final class DeliveryReports extends DTO
{
    public DeliveryReportsResults $results;
}
