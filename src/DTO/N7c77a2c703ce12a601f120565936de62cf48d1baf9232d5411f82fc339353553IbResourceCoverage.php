<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553IbResourceCoverageOutbound;
use \SDKRuntime\Attributes\Schema;
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"outbound":{"uniqueItems":true}}}')]
final class N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553IbResourceCoverage extends DTO
{
    public bool $inbound;

    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553IbResourceCoverageOutbound $outbound;
}
