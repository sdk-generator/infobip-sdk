<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\DnsRecordResponse;
use \TypedArray\TypedCollection;

final class DomainResponseDnsRecords extends TypedCollection
{
    protected DnsRecordResponse $type;
}
