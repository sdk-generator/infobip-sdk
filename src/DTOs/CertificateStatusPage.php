<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CertificateStatusResponseArray;
use \InfobipSDK\DTOs\CertificateDetailsPage\PageInfo;
use \SDKRuntime\Models\DTO;

final class CertificateStatusPage extends DTO
{
    public PageInfo $paging;

    public CertificateStatusResponseArray $results;
}
