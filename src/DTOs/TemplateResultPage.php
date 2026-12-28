<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TemplateApiResponseArray;
use \SDKRuntime\Models\DTO;

final class TemplateResultPage extends DTO
{
    public Pagination $pagination;

    public TemplateApiResponseArray $templates;
}
