<?php
/**
 * MkMage_SalesRepresentative extension
 *
 * NOTICE OF LICENSE
 *
 * This source file is subject to the MIT License
 * that is bundled with this package in the file LICENSE.txt.
 * It is also available through the world-wide-web at this URL:
 * http://opensource.org/licenses/mit-license.php
 *
 * @category MkMage
 * @package MkMage_SalesRepresentative
 * @copyright Copyright (c) 2023-24
 * @license http://opensource.org/licenses/mit-license.php MIT License
 */

/**
 * Sales Representative CustomerSaveAfter
 *
 * @category MkMage
 * @package MkMage_SalesRepresentative
 */

namespace MkMage\SalesRepresentative\Observer;

use MkMage\SalesRepresentative\Helper\Data;
use MkMage\SalesRepresentative\Model\ResourceModel\SalesRep;
use MkMage\SalesRepresentative\Model\SalesRepFactory;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\Exception\MailException;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Mail\Template\TransportBuilder;
use Magento\Framework\Translate\Inline\StateInterface;
use Magento\Store\Model\ScopeInterface;
use Magento\Store\Model\Store;
use Magento\Store\Model\StoreManagerInterface;
use Psr\Log\LoggerInterface;

class SendEmailToSalesRep implements ObserverInterface
{
    const XML_PATH_EMAIL_TEMPLATE_FIELD = 'salesrepresentative/general/email_settings/template';
    /* Here section and group refer to name of section and group where you create this field in configuration*/
    /**
     * @var ScopeConfigInterface
     */
    protected ScopeConfigInterface $_scopeConfig;
    /**
     * Store manager
     *
     * @var StoreManagerInterface
     */
    protected StoreManagerInterface $_storeManager;
    /**
     * @var StateInterface
     */
    protected StateInterface $inlineTranslation;
    /**
     * @var TransportBuilder
     */
    protected TransportBuilder $_transportBuilder;

    /**
     * @var string
     */
    protected string $temp_id;
    /**
     * @var LoggerInterface
     */
    private LoggerInterface $logger;
    /**
     * @var Data
     */
    private Data $_helper;
    /**
     * @var SalesRepFactory
     */
    private SalesRepFactory $salesRep;

    /**
     * @param ScopeConfigInterface $scopeConfig
     * @param StoreManagerInterface $storeManager
     * @param StateInterface $inlineTranslation
     * @param TransportBuilder $transportBuilder
     * @param Data $helper
     * @param SalesRepFactory $salesRepFactory
     * @param LoggerInterface $logger
     */
    public function __construct(
        ScopeConfigInterface  $scopeConfig,
        StoreManagerInterface $storeManager,
        StateInterface        $inlineTranslation,
        TransportBuilder      $transportBuilder,
        Data                  $helper,
        SalesRepFactory $salesRepFactory,
        LoggerInterface       $logger
    )
    {
        $this->_scopeConfig = $scopeConfig;
        $this->_storeManager = $storeManager;
        $this->inlineTranslation = $inlineTranslation;
        $this->_transportBuilder = $transportBuilder;
        $this->_helper = $helper;
        $this->salesRep = $salesRepFactory;
        $this->logger = $logger;
    }

    /**
     * @param Observer $observer
     * @return void
     */
    public function execute(Observer $observer): void
    {
        try {


            $order = $observer->getEvent()->getOrder();
            // Get Associated Sales Representative w.r.t current customer
            $salesRepId = $this->_helper->getSalesRepByCustomerId($order->getCustomerId());

            if ($salesRepId) {

                $salesRepData = $this->salesRep->create()->load($salesRepId,'user_id');
                //dd($salesRepData->getName());exit;
                $senderEmail = $this->_scopeConfig ->getValue('trans_email/ident_general/email', ScopeInterface::SCOPE_STORE);
                $senderName = $this->_scopeConfig ->getValue('trans_email/ident_general/name', ScopeInterface::SCOPE_STORE);

                $receiverEmail = $salesRepData->getSalesrepEmail();
                $receiverName = $salesRepData->getName();

                /* Here we prepare data for our email  */
                /* Receiver Detail  */
                $receiverInfo = [
                    'name' => $receiverName,
                    'email' => $receiverEmail
                ];
                /* Sender Detail  */
                $senderInfo = [
                    'name' => $senderName,
                    'email' => $senderEmail
                ];

                /* Assign values for your template variables  */
                $emailTemplateVariables = array();
                $emailTemplateVariables['message'] = "This is test email for sales rep";

                $this->sendEmailToSalesRep($emailTemplateVariables, $senderInfo, $receiverInfo);

            }



        } catch (\Exception $e) {
            $this->logger->info($e->getMessage());
        }
    }

    /**
     * Return store configuration value of your template field that which id you set for template
     *
     * @param string $path
     * @param int $storeId
     * @return mixed
     */
    protected function getConfigValue(string $path, int $storeId): mixed
    {
        return $this->_scopeConfig->getValue(
            $path,
            ScopeInterface::SCOPE_STORE,
            $storeId
        );
    }

    /**
     * Return store
     *
     * @return Store
     * @throws NoSuchEntityException
     */
    public function getStore(): Store
    {
        return $this->_storeManager->getStore();
    }

    /**
     * Return template id according to store
     *
     * @param $xmlPath
     * @return mixed
     * @throws NoSuchEntityException
     */
    public function getTemplateId($xmlPath): mixed
    {
        return $this->getConfigValue($xmlPath, $this->getStore()->getStoreId());
    }

    /**
     * [generateTemplate description]  with template file and templates variables values
     * @param Mixed $emailTemplateVariables
     * @param Mixed $senderInfo
     * @param Mixed $receiverInfo
     * @return SendEmailToSalesRep
     * @throws NoSuchEntityException
     * @throws MailException
     */
    public function generateTemplate(mixed $emailTemplateVariables, mixed $senderInfo, mixed $receiverInfo): SendEmailToSalesRep
    {
        $template = $this->_transportBuilder->setTemplateIdentifier($this->temp_id)
            ->setTemplateOptions(
                [
                    'area' => \Magento\Framework\App\Area::AREA_FRONTEND, /* here you can defile area and
                                                                                 store of template for which you prepare it */
                    'store' => $this->_storeManager->getStore()->getId(),
                ]
            )
            ->setTemplateVars($emailTemplateVariables)
            ->setFromByScope($senderInfo)
            ->addTo($receiverInfo['email'], $receiverInfo['name']);
        return $this;
    }
    /**
     * [sendEmailToSalesRep description]
     * @param Mixed $emailTemplateVariables
     * @param Mixed $senderInfo
     * @param Mixed $receiverInfo
     * @return void
     * @throws LocalizedException
     */
    public function sendEmailToSalesRep(mixed $emailTemplateVariables, mixed $senderInfo, mixed $receiverInfo): void
    {
        $this->temp_id = $this->getTemplateId(self::XML_PATH_EMAIL_TEMPLATE_FIELD);
        $this->inlineTranslation->suspend();
        $this->generateTemplate($emailTemplateVariables, $senderInfo, $receiverInfo);
        $transport = $this->_transportBuilder->getTransport();
        $transport->sendMessage();
        $this->inlineTranslation->resume();
    }
}
