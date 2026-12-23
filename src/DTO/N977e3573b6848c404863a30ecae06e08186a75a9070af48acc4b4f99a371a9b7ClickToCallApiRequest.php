<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N977e3573b6848c404863a30ecae06e08186a75a9070af48acc4b4f99a371a9b7ClickToCallApiRequestMessages;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class N977e3573b6848c404863a30ecae06e08186a75a9070af48acc4b4f99a371a9b7ClickToCallApiRequest extends DTO
{
    public string $bulkId;

    #[Required, Items(min: 1)]
    public N977e3573b6848c404863a30ecae06e08186a75a9070af48acc4b4f99a371a9b7ClickToCallApiRequestMessages $messages;
}
