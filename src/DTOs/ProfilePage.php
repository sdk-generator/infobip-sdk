<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ProfileResponseArray;
use \InfobipSDK\DTOs\CertificateDetailsPage\PageInfo;
use \SDKRuntime\Models\DTO;

final class ProfilePage extends DTO
{
    public PageInfo $paging;

    public ProfileResponseArray $results;
}
