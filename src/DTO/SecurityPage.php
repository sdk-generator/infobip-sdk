<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\SecurityPageResults;
use \SDKRuntime\Models\DTO;

final class SecurityPage extends DTO
{
    public PageInfo5 $paging;

    public SecurityPageResults $results;
}
