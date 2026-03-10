<?php
/**
 * @package  MkMage\Customerip
 * 
 */

namespace MkMage\Customerip\Api;

interface ConfigResolverInterface
{
    /**
     * Configuration paths
     */
    const PATH_ENABLE = 'customerip/general/enable';

    /**
     * @return bool
     */
    public function getIsEnable(): bool;
}
