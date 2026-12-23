<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ApiDomainAccess;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class DomainInfo extends DTO
{
    #[Required]
    public bool $createBounces;

    #[Required]
    public bool $createComplaints;

    #[Required]
    public ApiDomainAccess $dataAccess;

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
