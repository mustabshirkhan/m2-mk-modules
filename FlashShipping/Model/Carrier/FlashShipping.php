<?php
declare(strict_types=1);

namespace MkMage\FlashShipping\Model\Carrier;

use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\GraphQl\Exception\GraphQlInputException;
use Magento\Quote\Model\Quote\Address\RateRequest;
use Magento\Quote\Model\Quote\Address\RateResult\ErrorFactory;
use Magento\Quote\Model\Quote\Address\RateResult\Method;
use Magento\Quote\Model\Quote\Address\RateResult\MethodFactory;
use Magento\Shipping\Model\Carrier\AbstractCarrier;
use Magento\Shipping\Model\Carrier\CarrierInterface;
use Magento\Shipping\Model\Rate\Result;
use Magento\Shipping\Model\Rate\ResultFactory;
use MkMage\FlashShipping\Service\FlashApiService;
use Magento\Store\Model\ScopeInterface;
use Psr\Log\LoggerInterface;
use Magento\Directory\Model\ResourceModel\Region\Collection;
use MkMage\FlashShipping\Exception\FlashShippingRateApiException;

class FlashShipping extends AbstractCarrier implements CarrierInterface
{
    /**
     * @var string
     */
    protected $_code = 'flashshipping';

    /**
     * @var bool
     */
    protected $_isFixed = true;
    protected $centValue;

    public function __construct(
        private ScopeConfigInterface                                  $scopeConfig,
        private ErrorFactory                                          $rateErrorFactory,
        private LoggerInterface                                       $logger,
        private ResultFactory                                         $rateResultFactory,
        private MethodFactory                                         $rateMethodFactory,
        private FlashApiService                                       $flashApiService,
        private Collection                                            $regionCollectionFactory,
        private \Magento\Shipping\Model\Tracking\ResultFactory        $trackFactory,
        private \Magento\Shipping\Model\Tracking\Result\StatusFactory $trackStatusFactory,
        private \Magento\Customer\Model\Session                       $customerSession,
        private array                                                 $data = []
    )
    {
        parent::__construct($scopeConfig, $rateErrorFactory, $logger, $data);
        $this->centValue = (int)$this->scopeConfig->getValue('carriers/flashshipping/centsvalue', ScopeInterface::SCOPE_STORE) ?? 100;
    }

    /**
     * Flash Shipping Rates Collector
     * @param RateRequest $request
     * @return Result|bool
     */
    public function collectRates(RateRequest $request)
    {
        if (!$this->getConfigFlag('active')) {
            return false;
        }
        /** @var Method $method */
        $method = $this->rateMethodFactory->create();

        $method->setCarrier($this->_code);
        $method->setCarrierTitle($this->getConfigData('title'));

        $method->setMethod($this->_code);
        $method->setMethodTitle($this->getConfigData('name'));
        $shippingCost = (float)$this->getConfigData('shipping_cost');
        // calling flash shipping rate api.
        try {
            if (!$request->getDestCity() || !$request->getDestPostcode() || !$request->getDestRegionId()) {
                return false;
            }
            $flashShippingRate = $this->flashApiService->estimateRate(
                [
                    'city' => $request->getDestCity(),
                    'region' => $this->getRegionName($request->getDestRegionId()),
                    'postcode' => $request->getDestPostcode()
                ],
                $this->convertLbsToGrams($request->getPackageWeight())
            );
            if (!$flashShippingRate['data']) {
                return false;
            }
            if ($flashShippingRate['code'] === 1000) {
                throw new FlashShippingRateApiException($flashShippingRate['message'], $flashShippingRate['code'], null, $flashShippingRate);
            }
            $shippingCost = (float)($flashShippingRate['data']['estimatePrice'] / $this->centValue); // convert cents to baht
        } catch (FlashShippingRateApiException $e) {
            $e->logError();
//            throw new GraphQlInputException(__($e->getFlashApiErrorMessage()));
            return false;
        }

        $method->setPrice($shippingCost);
        $method->setCost($shippingCost);

        /** @var Result $result */
        $result = $this->rateResultFactory->create();
        $result->append($method);

        return $result;
    }

    /**
     * @param int $regionId
     * @return string
     */
    public function getRegionName(string|int $regionId): string|null
    {
        $region = $this->regionCollectionFactory
            ->getItemById($regionId);

        return $region?->getName();
    }

    /**
     * 1 lb = 453.592 g. Converting lb to gram
     * @param float $weight
     * @return float
     */
    private function convertLbsToGrams(float $weight): float
    {
        return $weight * 453.592;
    }

    /**
     * @return array
     */
    public function getAllowedMethods(): array
    {
        return [$this->_code => $this->getConfigData('name')];
    }

    /**
     * @param $trackingNumber
     *
     * @return Status
     */
    public function getTrackingInfo($trackingNumber)
    {
        $result = $this->trackFactory->create();
        $tracking = $this->trackStatusFactory->create();

        $tracking->setCarrier($this->_code);
        $tracking->setCarrierTitle('Flash Express Shipping');
        $tracking->setTracking($trackingNumber);
        $result->append($tracking);
        return $tracking;
    }

}

