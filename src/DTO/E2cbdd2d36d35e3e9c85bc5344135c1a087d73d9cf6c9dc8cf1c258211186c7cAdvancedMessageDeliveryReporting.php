<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class E2cbdd2d36d35e3e9c85bc5344135c1a087d73d9cf6c9dc8cf1c258211186c7cAdvancedMessageDeliveryReporting extends DTO
{
    public bool $intermediateReport;

    public bool $notify;

    public bool $receiveTriggeredFailoverReports;

    public string $url;
}
