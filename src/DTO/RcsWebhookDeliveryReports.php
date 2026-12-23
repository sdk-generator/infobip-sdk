<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\RcsWebhookDeliveryReportsResults;
use \SDKRuntime\Models\DTO;

final class RcsWebhookDeliveryReports extends DTO
{
    public RcsWebhookDeliveryReportsResults $results;
}
