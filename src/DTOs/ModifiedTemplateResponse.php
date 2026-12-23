<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\ModifiedTemplateResponseResults;
use \SDKRuntime\Models\DTO;

final class ModifiedTemplateResponse extends DTO
{
    public ModifiedTemplateResponseResults $results;
}
