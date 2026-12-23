<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CallsConfigurationPageResults;
use \SDKRuntime\Models\DTO;

final class CallsConfigurationPage extends DTO
{
    public PageInfo $paging;

    public CallsConfigurationPageResults $results;
}
