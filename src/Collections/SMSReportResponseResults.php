<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\SmsReport;
use \TypedArray\TypedCollection;

final class SMSReportResponseResults extends TypedCollection
{
    protected SmsReport $type;
}
