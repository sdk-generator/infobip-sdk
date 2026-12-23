<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\PushConfigurationPageResponseResults;
use \SDKRuntime\Models\DTO;

final class PushConfigurationPageResponse extends DTO
{
    public PageInfo6 $pageInfo;

    public PushConfigurationPageResponseResults $results;
}
