<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AgentResponseArray;
use \SDKRuntime\Models\DTO;

final class AgentResponseResultPage extends DTO
{
    public AgentResponseArray $agents;

    public Pagination $pagination;
}
