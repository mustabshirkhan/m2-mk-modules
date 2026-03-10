<?php

declare(strict_types=1);

namespace MkMage\PopularitySort\Plugin;

use Exception;
use Magento\Catalog\Model\ProductFactory;
use Magento\Framework\App\ResourceConnection;
use Magento\Sales\Api\Data\OrderInterface;
use Magento\Sales\Api\OrderManagementInterface;
use Magento\Sales\Model\OrderFactory;
use Magento\Store\Model\StoreManagerInterface;
use Psr\Log\LoggerInterface;

class PopularityCount
{
    private LoggerInterface $logger;
    private OrderFactory $orderFactory;
    private ProductFactory $productFactory;
    private ResourceConnection $resourceConnection;
    private StoreManagerInterface $storeManager;

    public function __construct(
        LoggerInterface       $logger,
        OrderFactory          $orderFactory,
        ProductFactory        $productFactory,
        ResourceConnection    $resourceConnection,
        StoreManagerInterface $storeManager
    ) {
        $this->logger = $logger;
        $this->orderFactory = $orderFactory;
        $this->productFactory = $productFactory;
        $this->resourceConnection = $resourceConnection;
        $this->storeManager = $storeManager;
    }

    public function beforePlace(OrderManagementInterface $subject, OrderInterface $order)
    {
        try {
            $this->logger->info('Order Id: ' . $order->getId());
            //$orderObj = $this->orderFactory->create()->load($order->getId());
            foreach ($order->getAllItems() as $eachItem) {
                $itemOrderedQty = $this->getItemOrderedQty($eachItem->getProductId());
                $objProd = $eachItem->getProduct(); //$this->productFactory->create()->load($eachItem->getProductId());
                $objProd->setPopularity($itemOrderedQty);
                $objProd->setStoreId($eachItem->getStoreId());
                $objProd->save();
                $this->logger->info("Product Id: " . $eachItem->getProductId() . " Quantity: " . $itemOrderedQty . " Order Id: " . $order->getId());
            }
        } catch (Exception $e) {
            $this->logger->debug($e->getMessage());
        }
        return [$order];
    }

    public function getItemOrderedQty($productId)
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

    public function getStoreId()
    {
        return $this->storeManager->getStore()->getId();
    }
}
