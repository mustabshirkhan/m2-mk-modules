<?php


namespace MkMage\Customerip\Model;

use MkMage\Customerip\Api\ConfigResolverInterface;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\HTTP\PhpEnvironment\RemoteAddress;

class Visitor extends \Magento\Customer\Model\ResourceModel\Visitor
{
    /**
     * Request object
     *
     * @var \Magento\Framework\App\RequestInterface
     */
    protected $request;

    /**
     * @var RemoteAddress
     */

    protected $remoteAddress;
    /**
     * @var ConfigResolverInterface
     */
    protected $configResolver;

    /**
     * Visitor constructor.
     * @param ConfigResolverInterface $configResolver
     * @param RequestInterface $httpRequest
     * @param RemoteAddress $remoteAddress
     * @param \Magento\Framework\Model\ResourceModel\Db\Context $context
     * @param \Magento\Framework\Stdlib\DateTime\DateTime $date
     * @param \Magento\Framework\Stdlib\DateTime $dateTime
     * @param null $connectionName
     */
    public function __construct(
        ConfigResolverInterface $configResolver,
        RequestInterface $httpRequest,
        RemoteAddress $remoteAddress,
        \Magento\Framework\Model\ResourceModel\Db\Context $context,
        \Magento\Framework\Stdlib\DateTime\DateTime $date,
        \Magento\Framework\Stdlib\DateTime $dateTime,
        $connectionName = null
    ) {
        $this->configResolver = $configResolver;
        $this->request = $httpRequest;
        $this->remoteAddress = $remoteAddress;
        parent::__construct($context, $date, $dateTime, $connectionName);
    }


    /**
     * @param \Magento\Framework\Model\AbstractModel $visitor
     * @return array
     */
    protected function _prepareDataForSave(\Magento\Framework\Model\AbstractModel $visitor)
    {

        return [
            'customer_id' => $visitor->getCustomerId(),
            'session_id' => $visitor->getSessionId(),
            'last_visit_at' => $visitor->getLastVisitAt(),
            'customer_ip' => $this->configResolver->getIsEnable() ? $this->getIpAddressFromRequest($this->request->getContent()) ? $this->getIpAddressFromRequest($this->request->getContent()) : $this->getRemoteIpAddress() : ''
        ];
    }

    /**
     * @return false|mixed|string
     */
    protected function getRemoteIpAddress()
    {
        // Extra check for Proxy
        if (!empty($this->remoteAddress->getRemoteAddress())) {
            $ip = $this->remoteAddress->getRemoteAddress();
        } else {
            $serverInfo = $this->request->getServer();
            $remoteIp = isset($serverInfo['HTTP_X_FORWARDED_FOR']) ? $serverInfo['HTTP_X_FORWARDED_FOR'] : $serverInfo['REMOTE_ADDR'];
            $ipArr = explode(',', $remoteIp);
            $ip = isset($ipArr[0]) ? $ipArr[0] : '127.0.0.1';
        }
        return $ip;
    }

    protected function getIpAddressFromRequest(string $request) : string
    {
        $extractIpv4Pattern = "/(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\\.(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\\.(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)\\.(?:25[0-5]|2[0-4][0-9]|[01]?[0-9][0-9]?)/";
        preg_match_all($extractIpv4Pattern, $request, $matches);
        return $matches[0][0];
    }
}
