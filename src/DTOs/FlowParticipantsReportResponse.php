<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\FlowParticipantsReportResponseParticipants;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class FlowParticipantsReportResponse extends DTO
{
    public string $callbackData;

    #[Required]
    public int $campaignId;

    #[Required]
    public string $operationId;

    #[Required]
    public FlowParticipantsReportResponseParticipants $participants;
}
