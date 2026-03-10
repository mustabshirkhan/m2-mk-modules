<?php

namespace MkMage\OrderNotes\Setup\Patch\Schema;

use Magento\Framework\DB\Ddl\Table;
use Magento\Framework\Setup\ModuleDataSetupInterface;
use Magento\Framework\Setup\Patch\SchemaPatchInterface;

class UpdateOrderNotesColumnToQuote implements SchemaPatchInterface
{
    private $moduleDataSetup;


    public function __construct(
        ModuleDataSetupInterface $moduleDataSetup
    )
    {
        $this->moduleDataSetup = $moduleDataSetup;
    }


    public static function getDependencies()
    {
        return [];
    }


    public function getAliases()
    {
        return [];
    }

    public function apply()
    {
        $this->moduleDataSetup->startSetup();
        $this->moduleDataSetup->getConnection()->changeColumn(
            $this->moduleDataSetup->getTable('quote'),
            'order_notes',
            'order_notes',

            [
                'type' => Table::TYPE_TEXT,
                'length' => '2K',
                'nullable' => true,
                'comment' => 'order notes',
            ]
        );
        $this->moduleDataSetup->getConnection()->changeColumn(
            $this->moduleDataSetup->getTable('sales_order'),
            'order_notes',
            'order_notes',

            [
                'type' => Table::TYPE_TEXT,
                'length' => '2K',
                'nullable' => true,
                'comment' => 'order notes',
            ]
        );
        $this->moduleDataSetup->endSetup();
    }
}
