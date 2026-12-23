<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ZaloReportSingle;
use \TypedArray\TypedCollection;

final class ZaloReportRequestResults extends TypedCollection
{
    protected ZaloReportSingle $type;
}
