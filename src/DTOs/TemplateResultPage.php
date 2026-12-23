<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TemplateResultPageTemplates;
use \SDKRuntime\Models\DTO;

final class TemplateResultPage extends DTO
{
    public Pagination $pagination;

    public TemplateResultPageTemplates $templates;
}
