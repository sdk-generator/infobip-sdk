<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\MarkupLanguageRecordingApiResponse;
use \TypedArray\TypedCollection;

final class CallsMarkupLanguageRecordingPageResults extends TypedCollection
{
    protected MarkupLanguageRecordingApiResponse $type;
}
