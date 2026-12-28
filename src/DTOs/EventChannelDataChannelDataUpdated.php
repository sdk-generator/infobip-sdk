<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class EventChannelDataChannelDataUpdated extends DTO
{
    public ChannelDataUpdated $channelData;

    public InvokerInfo $invoker;

    public PersonBasicInfo $person;
}
