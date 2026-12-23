<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\AgentResponseResultPageAgents;
use \SDKRuntime\Models\DTO;

final class AgentResponseResultPage extends DTO
{
    public AgentResponseResultPageAgents $agents;

    public Pagination $pagination;
}
