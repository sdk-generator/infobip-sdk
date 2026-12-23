<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DomainResponseDnsRecords;
use \InfobipSDK\Enums\BlocklistConfigurationLevel;
use \SDKRuntime\Models\DTO;

final class DomainResponse extends DTO
{
    public bool $active;

    public bool $blocked;

    public BlocklistConfigurationLevel $blocklistConfigurationLevel;

    public string $brandedDomainName;

    public string $createdAt;

    public DomainResponseDnsRecords $dnsRecords;

    public int $domainId;

    public string $domainName;

    public TrackingResponse $tracking;
}
