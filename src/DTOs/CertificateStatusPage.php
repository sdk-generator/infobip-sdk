<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CertificateStatusResponseArray;
use \InfobipSDK\DTOs\Subscriptions\Resource1\Certificates\Get\PageInfo;
use \SDKRuntime\Models\DTO;

final class CertificateStatusPage extends DTO
{
    public PageInfo $paging;

    public CertificateStatusResponseArray $results;
}
