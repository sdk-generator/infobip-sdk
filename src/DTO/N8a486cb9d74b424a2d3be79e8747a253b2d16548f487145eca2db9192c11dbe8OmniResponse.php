<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N8a486cb9d74b424a2d3be79e8747a253b2d16548f487145eca2db9192c11dbe8OmniResponseMessages;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class N8a486cb9d74b424a2d3be79e8747a253b2d16548f487145eca2db9192c11dbe8OmniResponse extends DTO
{
    #[ResponseOnly]
    public string $bulkId;

    #[ResponseOnly]
    public N8a486cb9d74b424a2d3be79e8747a253b2d16548f487145eca2db9192c11dbe8OmniResponseMessages $messages;
}
