<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Ott\Rcs\Resource1\Message\Post\CardContent;

use \InfobipSDK\DTOs\{
    CreateCalendarEventSuggestion, DialPhoneSuggestion, OpenUrlSuggestion, ReplySuggestion, RequestLocationSuggestion,
    ShowLocationSuggestion
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Suggestions extends TypedCollection
{
    #[Discriminator('type', ['CREATE_CALENDAR_EVENT' => CreateCalendarEventSuggestion::class, 'DIAL_PHONE' => DialPhoneSuggestion::class, 'OPEN_URL' => OpenUrlSuggestion::class, 'REPLY' => ReplySuggestion::class, 'REQUEST_LOCATION' => RequestLocationSuggestion::class, 'SHOW_LOCATION' => ShowLocationSuggestion::class])]
    protected CreateCalendarEventSuggestion|DialPhoneSuggestion|OpenUrlSuggestion|ReplySuggestion|RequestLocationSuggestion|ShowLocationSuggestion $type;
}
