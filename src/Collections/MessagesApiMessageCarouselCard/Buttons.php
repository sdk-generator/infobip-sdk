<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\MessagesApiMessageCarouselCard;

use \InfobipSDK\DTOs\{
    MessagesApiMessageAddCalendarEventButton, MessagesApiMessageDialPhoneButton, MessagesApiMessageOpenUrlButton,
    MessagesApiMessageReplyButton, MessagesApiMessageRequestLocationButton, MessagesApiMessageShowLocationButton
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Buttons extends TypedCollection
{
    #[Discriminator('type', ['ADD_CALENDAR_EVENT' => MessagesApiMessageAddCalendarEventButton::class, 'DIAL_PHONE' => MessagesApiMessageDialPhoneButton::class, 'OPEN_URL' => MessagesApiMessageOpenUrlButton::class, 'REPLY' => MessagesApiMessageReplyButton::class, 'REQUEST_LOCATION' => MessagesApiMessageRequestLocationButton::class, 'SHOW_LOCATION' => MessagesApiMessageShowLocationButton::class])]
    protected MessagesApiMessageAddCalendarEventButton|MessagesApiMessageDialPhoneButton|MessagesApiMessageOpenUrlButton|MessagesApiMessageReplyButton|MessagesApiMessageRequestLocationButton|MessagesApiMessageShowLocationButton $type;
}
