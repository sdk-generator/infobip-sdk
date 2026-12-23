<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N53ea038e2044401649ce25e79296cd97fe7d6f7f97d15a035e41419183f810a1ApiDomainAccess;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N53ea038e2044401649ce25e79296cd97fe7d6f7f97d15a035e41419183f810a1DomainInfo extends DTO
{
    #[Required]
    public bool $createBounces;

    #[Required]
    public bool $createComplaints;

    #[Required]
    public N53ea038e2044401649ce25e79296cd97fe7d6f7f97d15a035e41419183f810a1ApiDomainAccess $dataAccess;

    #[Required]
    public bool $deleteBounces;

    #[Required]
    public bool $deleteComplaints;

    #[Required]
    public bool $deleteOverquotas;

    #[Required]
    public string $domainName;

    #[Required]
    public bool $readBounces;

    #[Required]
    public bool $readComplaints;

    #[Required]
    public bool $readOverquotas;
}
