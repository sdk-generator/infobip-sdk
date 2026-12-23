<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\CallsMarkupLanguageRecordingPageResults;
use \SDKRuntime\Models\DTO;

final class CallsMarkupLanguageRecordingPage extends DTO
{
    public PageInfo $paging;

    public CallsMarkupLanguageRecordingPageResults $results;
}
