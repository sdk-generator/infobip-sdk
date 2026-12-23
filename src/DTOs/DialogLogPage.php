<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DialogLogPageResults;
use \SDKRuntime\Models\DTO;

final class DialogLogPage extends DTO
{
    public PageInfo $paging;

    public DialogLogPageResults $results;
}
