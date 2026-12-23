<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\{
    MmsOutboundLinkSegment2, MmsOutboundSmilSegment2, MmsOutboundTextSegment2, MmsOutboundUploadedReferenceSegment2
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class MmsOutboundContent2MessageSegments extends TypedCollection
{
    #[Discriminator('type', ['LINK' => MmsOutboundLinkSegment2::class, 'SMIL' => MmsOutboundSmilSegment2::class, 'TEXT' => MmsOutboundTextSegment2::class, 'UPLOADED_REFERENCE' => MmsOutboundUploadedReferenceSegment2::class])]
    protected MmsOutboundLinkSegment2|MmsOutboundSmilSegment2|MmsOutboundTextSegment2|MmsOutboundUploadedReferenceSegment2 $type;
}
