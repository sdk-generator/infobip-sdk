<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Voice\RinglessVoicemail;

use \InfobipSDK\DTOs\Voice\RinglessVoicemail\DeliveryReport;
use \TypedArray\TypedCollection;

final class DeliveryReportArray extends TypedCollection
{
    protected DeliveryReport $type;
}
