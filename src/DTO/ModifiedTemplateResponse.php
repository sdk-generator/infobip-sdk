<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\ModifiedTemplateResponseResults;
use \SDKRuntime\Models\DTO;

final class ModifiedTemplateResponse extends DTO
{
    public ModifiedTemplateResponseResults $results;
}
