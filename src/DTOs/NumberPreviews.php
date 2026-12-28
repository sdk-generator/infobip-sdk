<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\NumberPreviewArray;
use \SDKRuntime\Models\DTO;

final class NumberPreviews extends DTO
{
    public NumberPreviewArray $numberPreviews;
}
