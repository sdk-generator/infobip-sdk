<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CertificateStatusPageResults;
use \SDKRuntime\Models\DTO;

final class CertificateStatusPage extends DTO
{
    public PageInfo5 $paging;

    public CertificateStatusPageResults $results;
}
