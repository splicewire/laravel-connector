<?php

namespace Splicewire\Client\DeviceFlow;

enum DeviceFlowStatus: string
{
    case Approved = 'approved';
    case Denied = 'denied';
    case Expired = 'expired';
}
