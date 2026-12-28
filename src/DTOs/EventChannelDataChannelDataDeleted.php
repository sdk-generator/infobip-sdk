<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class EventChannelDataChannelDataDeleted extends DTO
{
    public ChannelDataDeleted $channelData;

    public InvokerInfo $invoker;

    public PersonBasicInfo $person;
}
