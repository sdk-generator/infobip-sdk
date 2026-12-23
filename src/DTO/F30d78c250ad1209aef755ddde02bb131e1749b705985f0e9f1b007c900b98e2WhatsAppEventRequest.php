<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2WhatsAppEventRequestEvents;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2WhatsAppEventRequest extends DTO
{
    #[Required, Items(min: 1)]
    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2WhatsAppEventRequestEvents $events;

    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2DefaultEventRequestOptions $options;
}
