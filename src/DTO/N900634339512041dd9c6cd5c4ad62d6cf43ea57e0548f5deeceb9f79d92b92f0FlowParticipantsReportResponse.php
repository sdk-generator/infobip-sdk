<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0FlowParticipantsReportResponseParticipants;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0FlowParticipantsReportResponse extends DTO
{
    public string $callbackData;

    #[Required]
    public int $campaignId;

    #[Required]
    public string $operationId;

    #[Required]
    public N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0FlowParticipantsReportResponseParticipants $participants;
}
