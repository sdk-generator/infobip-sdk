<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\BotResultPageBots;
use \SDKRuntime\Models\DTO;

final class BotResultPage extends DTO
{
    public BotResultPageBots $bots;

    public Pagination $pagination;
}
