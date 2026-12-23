<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\DnsRecordResponse;
use \TypedArray\TypedCollection;

final class DomainResponseDnsRecords extends TypedCollection
{
    protected DnsRecordResponse $type;
}
