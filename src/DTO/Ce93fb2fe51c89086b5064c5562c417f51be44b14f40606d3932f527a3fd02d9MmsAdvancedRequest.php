<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\Ce93fb2fe51c89086b5064c5562c417f51be44b14f40606d3932f527a3fd02d9MmsAdvancedRequestMessages;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class Ce93fb2fe51c89086b5064c5562c417f51be44b14f40606d3932f527a3fd02d9MmsAdvancedRequest extends DTO
{
    public string $bulkId;

    #[Required, Items(min: 1)]
    public Ce93fb2fe51c89086b5064c5562c417f51be44b14f40606d3932f527a3fd02d9MmsAdvancedRequestMessages $messages;
}
