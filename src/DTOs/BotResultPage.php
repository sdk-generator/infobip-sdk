<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BotApiModelArray;
use \SDKRuntime\Models\DTO;

final class BotResultPage extends DTO
{
    public BotApiModelArray $bots;

    public Pagination $pagination;
}
