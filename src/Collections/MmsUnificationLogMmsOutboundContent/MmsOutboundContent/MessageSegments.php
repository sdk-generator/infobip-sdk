<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\MmsUnificationLogMmsOutboundContent\MmsOutboundContent;

use \InfobipSDK\DTOs\MmsUnificationLogMmsOutboundContent\{
    MmsOutboundLinkSegment, MmsOutboundSmilSegment, MmsOutboundTextSegment, MmsOutboundUploadedReferenceSegment
};
use \SDKRuntime\Attributes\Discriminator;
use \TypedArray\TypedCollection;

final class MessageSegments extends TypedCollection
{
    #[Discriminator('type', ['LINK' => MmsOutboundLinkSegment::class, 'SMIL' => MmsOutboundSmilSegment::class, 'TEXT' => MmsOutboundTextSegment::class, 'UPLOADED_REFERENCE' => MmsOutboundUploadedReferenceSegment::class])]
    protected MmsOutboundLinkSegment|MmsOutboundSmilSegment|MmsOutboundTextSegment|MmsOutboundUploadedReferenceSegment $type;
}
