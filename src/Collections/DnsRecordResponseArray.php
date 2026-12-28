<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\DnsRecordResponse;
use \TypedArray\TypedCollection;

final class DnsRecordResponseArray extends TypedCollection
{
    protected DnsRecordResponse $type;
}
