<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\HiyaPhoneNumberCrossBusinessPageResults;
use \SDKRuntime\Models\DTO;

final class HiyaPhoneNumberCrossBusinessPage extends DTO
{
    public PageInfo $paging;

    public HiyaPhoneNumberCrossBusinessPageResults $results;
}
