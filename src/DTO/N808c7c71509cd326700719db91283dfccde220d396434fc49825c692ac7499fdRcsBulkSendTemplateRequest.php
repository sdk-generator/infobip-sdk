<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N808c7c71509cd326700719db91283dfccde220d396434fc49825c692ac7499fdRcsBulkSendTemplateRequestMessages;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N808c7c71509cd326700719db91283dfccde220d396434fc49825c692ac7499fdRcsBulkSendTemplateRequest extends DTO
{
    #[Required]
    public N808c7c71509cd326700719db91283dfccde220d396434fc49825c692ac7499fdRcsBulkSendTemplateRequestMessages $messages;
}
