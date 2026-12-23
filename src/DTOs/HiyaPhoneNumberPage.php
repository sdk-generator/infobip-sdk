<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\HiyaPhoneNumberPageResults;
use \SDKRuntime\Models\DTO;

final class HiyaPhoneNumberPage extends DTO
{
    public PageInfo $paging;

    public HiyaPhoneNumberPageResults $results;
}
