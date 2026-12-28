<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SecurityResponseArray;
use \InfobipSDK\DTOs\CertificateDetailsPage\PageInfo;
use \SDKRuntime\Models\DTO;

final class SecurityPage extends DTO
{
    public PageInfo $paging;

    public SecurityResponseArray $results;
}
