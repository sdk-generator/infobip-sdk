<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\RcsTemplateTextWithPdfContent;

use \InfobipSDK\DTOs\{
    RcsTemplateCreateCalendarEventSuggestion, RcsTemplateDialPhoneSuggestion, RcsTemplateOpenUrlSuggestion,
    RcsTemplateReplySuggestion, RcsTemplateRequestLocationSuggestion, RcsTemplateShowLocationSuggestion
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class Suggestions extends TypedCollection
{
    #[Discriminator('type', ['CREATE_CALENDAR_EVENT' => RcsTemplateCreateCalendarEventSuggestion::class, 'DIAL_PHONE' => RcsTemplateDialPhoneSuggestion::class, 'OPEN_URL' => RcsTemplateOpenUrlSuggestion::class, 'REPLY' => RcsTemplateReplySuggestion::class, 'REQUEST_LOCATION' => RcsTemplateRequestLocationSuggestion::class, 'SHOW_LOCATION' => RcsTemplateShowLocationSuggestion::class])]
    protected RcsTemplateCreateCalendarEventSuggestion|RcsTemplateDialPhoneSuggestion|RcsTemplateOpenUrlSuggestion|RcsTemplateReplySuggestion|RcsTemplateRequestLocationSuggestion|RcsTemplateShowLocationSuggestion $type;
}
