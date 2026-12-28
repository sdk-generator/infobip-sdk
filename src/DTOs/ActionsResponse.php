<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Push\Resource1\Applications\ByApplicationCode\Configurations\ByConfigurationKey\Actions\Get\ActionResponseArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ActionsResponse extends DTO
{
    #[Required]
    public ActionResponseArray $actions;
}
