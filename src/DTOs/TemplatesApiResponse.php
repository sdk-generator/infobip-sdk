<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\TemplatesApiResponse\Templates;
use \SDKRuntime\Models\DTO;

final class TemplatesApiResponse extends DTO
{
    public Templates $templates;
}
