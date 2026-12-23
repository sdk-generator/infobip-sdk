<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\DeliveryReports9Results;
use \SDKRuntime\Models\DTO;

final class DeliveryReports9 extends DTO
{
    public DeliveryReports9Results $results;
}
