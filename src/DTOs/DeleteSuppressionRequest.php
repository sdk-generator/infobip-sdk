<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\DeleteSuppressionArray;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class DeleteSuppressionRequest extends DTO
{
    #[Required, Length(min: 1, max: 10)]
    public DeleteSuppressionArray $suppressions;
}
