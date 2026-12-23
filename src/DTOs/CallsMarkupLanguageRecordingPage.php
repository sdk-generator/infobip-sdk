<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CallsMarkupLanguageRecordingPageResults;
use \SDKRuntime\Models\DTO;

final class CallsMarkupLanguageRecordingPage extends DTO
{
    public PageInfo $paging;

    public CallsMarkupLanguageRecordingPageResults $results;
}
