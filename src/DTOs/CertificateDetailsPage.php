<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CertificateDetailsPageResults;
use \SDKRuntime\Models\DTO;

final class CertificateDetailsPage extends DTO
{
    public PageInfo5 $paging;

    public CertificateDetailsPageResults $results;
}
