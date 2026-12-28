<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TriggerApiResponseArray;
use \SDKRuntime\Models\DTO;

final class TriggerApiResultPage extends DTO
{
    public TriggerApiResponseArray $items;

    public Pagination $pagination;
}
