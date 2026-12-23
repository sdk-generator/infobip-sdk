<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DialogPageResults;
use \SDKRuntime\Models\DTO;

final class DialogPage extends DTO
{
    public PageInfo $paging;

    public DialogPageResults $results;
}
