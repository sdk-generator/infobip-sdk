<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\RcsOutboundProviderTemplateContent;

use \InfobipSDK\DTOs\RcsOutboundProviderTemplateContent\Parameter;
use \TypedArray\TypedCollection;

final class ParameterArray extends TypedCollection
{
    protected Parameter $type;
}
