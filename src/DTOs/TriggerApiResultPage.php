<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TriggerApiResultPageItems;
use \SDKRuntime\Models\DTO;

final class TriggerApiResultPage extends DTO
{
    public TriggerApiResultPageItems $items;

    public Pagination $pagination;
}
