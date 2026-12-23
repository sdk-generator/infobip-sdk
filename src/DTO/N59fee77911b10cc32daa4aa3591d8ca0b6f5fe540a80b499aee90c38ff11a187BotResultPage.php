<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187BotResultPageBots;
use \SDKRuntime\Models\DTO;

final class N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187BotResultPage extends DTO
{
    public N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187BotResultPageBots $bots;

    public N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187Pagination $pagination;
}
