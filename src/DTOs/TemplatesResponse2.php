<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TemplatesResponse2Templates;
use \SDKRuntime\Models\DTO;

final class TemplatesResponse2 extends DTO
{
    public TemplatesResponse2Templates $templates;
}
