<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\HiyaPhoneJobPageResults;
use \SDKRuntime\Models\DTO;

final class HiyaPhoneJobPage extends DTO
{
    public PageInfo $paging;

    public HiyaPhoneJobPageResults $results;
}
