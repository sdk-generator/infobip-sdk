<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CertificateDetailsResponseArray;
use \InfobipSDK\DTOs\CertificateDetailsPage\PageInfo;
use \SDKRuntime\Models\DTO;

final class CertificateDetailsPage extends DTO
{
    public PageInfo $paging;

    public CertificateDetailsResponseArray $results;
}
