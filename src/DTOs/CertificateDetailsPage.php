<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CertificateDetailsResponseArray;
use \InfobipSDK\DTOs\Subscriptions\Resource1\Certificates\Get\PageInfo;
use \SDKRuntime\Models\DTO;

final class CertificateDetailsPage extends DTO
{
    public PageInfo $paging;

    public CertificateDetailsResponseArray $results;
}
