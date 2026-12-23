<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Models\DTO;

final class EventChannelDataChannelDataCreated extends DTO
{
    public ChannelDataCreated $channelData;

    public InvokerInfo $invoker;

    public PersonBasicInfo $person;
}
