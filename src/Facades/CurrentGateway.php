<?php

namespace JJSoftwareLtd\CurrentGateway\Facades;

use Illuminate\Support\Facades\Facade;
use JJSoftwareLtd\CurrentGateway\CurrentGatewayBase;

/**
 * @see CurrentGatewayBase
 */
class CurrentGateway extends Facade
{
    protected static function getFacadeAccessor()
    {
        return 'current-gateway';
    }
}
