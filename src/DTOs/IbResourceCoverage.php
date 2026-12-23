<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\IbResourceCoverageOutbound;
use \SDKRuntime\Attributes\Schema;
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"outbound":{"uniqueItems":true}}}')]
final class IbResourceCoverage extends DTO
{
    public bool $inbound;

    public IbResourceCoverageOutbound $outbound;
}
