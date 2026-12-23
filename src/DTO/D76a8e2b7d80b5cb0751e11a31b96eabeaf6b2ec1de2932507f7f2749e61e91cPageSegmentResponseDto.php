<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\D76a8e2b7d80b5cb0751e11a31b96eabeaf6b2ec1de2932507f7f2749e61e91cPageSegmentResponseDtoResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class D76a8e2b7d80b5cb0751e11a31b96eabeaf6b2ec1de2932507f7f2749e61e91cPageSegmentResponseDto extends DTO
{
    #[Required]
    public D76a8e2b7d80b5cb0751e11a31b96eabeaf6b2ec1de2932507f7f2749e61e91cPageInfo $paging;

    #[Required]
    public D76a8e2b7d80b5cb0751e11a31b96eabeaf6b2ec1de2932507f7f2749e61e91cPageSegmentResponseDtoResults $results;
}
