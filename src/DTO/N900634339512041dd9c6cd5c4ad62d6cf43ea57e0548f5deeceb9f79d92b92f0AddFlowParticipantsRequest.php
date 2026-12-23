<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0AddFlowParticipantsRequestParticipants;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0AddFlowParticipantsRequest extends DTO
{
    #[Length(max: 2000)]
    public string $callbackData;

    #[Length(max: 1000)]
    public string $notifyUrl;

    #[Required]
    public N900634339512041dd9c6cd5c4ad62d6cf43ea57e0548f5deeceb9f79d92b92f0AddFlowParticipantsRequestParticipants $participants;

    public bool $skipMergeDuplicates;
}
