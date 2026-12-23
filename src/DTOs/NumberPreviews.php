<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\NumberPreviewsNumberPreviews;
use \SDKRuntime\Attributes\Schema;
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"numberPreviews":{"uniqueItems":true}}}')]
final class NumberPreviews extends DTO
{
    public NumberPreviewsNumberPreviews $numberPreviews;
}
