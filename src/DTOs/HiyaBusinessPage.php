<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\HiyaBusinessPageResults;
use \SDKRuntime\Models\DTO;

final class HiyaBusinessPage extends DTO
{
    public PageInfo $paging;

    public HiyaBusinessPageResults $results;
}
