<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\FlowDataResponse;
use \TypedArray\TypedCollection;

final class GetSenderFlowsResponseFlows extends TypedCollection
{
    protected FlowDataResponse $type;
}
