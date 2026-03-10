<?php

namespace MkMage\PopularitySort\Observer;

use Exception;
use Magento\Catalog\Model\ProductFactory;
use Magento\Framework\App\ResourceConnection;
use Magento\Framework\Event\Observer;
use Magento\Framework\Event\ObserverInterface;
use Magento\Sales\Model\OrderFactory;
use Magento\Store\Model\StoreManagerInterface;
use Psr\Log\LoggerInterface;

class PopularityCount implements ObserverInterface
{

    public function __construct(
        protected LoggerInterface       $logger,
        protected OrderFactory          $orderFactory,
        protected ProductFactory        $productFactory,
        protected ResourceConnection    $resourceConnection,
        protected StoreManagerInterface $storeManager
    )
    {

    }

    /**
     * @param Observer $observer
     * @return void
     */
    public function execute(Observer $observer)
    {
        try {
            $order = $observer->getOrder();
            $this->logger->info('Order Id: ' . $order->getId());
            $orderObj = $this->orderFactory->create()->load($order->getId());
            foreach ($orderObj->getAllItems() as $eachItem) {
                $itemOrderedQty = $this->getItemOrderedQty($eachItem->getProductId());
                $objProd = $this->productFactory->create()->load($eachItem->getProductId());
                $objProd->setPopularity($itemOrderedQty);
                $objProd->setStoreId($eachItem->getStoreId());
                $objProd->save();
                $this->logger->info("Product Id: " . $eachItem->getProductId() . " Quantity: " . $itemOrderedQty . " Order Id: " . $order->getId());
            }
        } catch (Exception $e) {
            $this->logger->debug($e->getMessage());
        }
    }

    public function getItemOrderedQty(int $productId): int
    {
        try {
            $connection = $this->resourceConnection->getConnection();
            $tableName = $this->resourceConnection->getTableName('sales_order_item');
            $sql = "Select SUM(qty_ordered) FROM " . $tableName . " where product_id = " . $productId . " and store_id=" . $this->getStoreId();
            $result = $connection->query($sql);
            if (count((array)$result) > 0) {
                foreach ($result as $row) {
                    if (isset($row['SUM(qty_ordered)'])) {
                        return $row['SUM(qty_ordered)'];
                    }
                }
            }
        } catch (Exception $e) {
            $this->logger->debug($e->getMessage());
        }
        return 0;
    }

    public function getStoreId(): int
    {
        return $this->storeManager->getStore()->getId();
    }
}
