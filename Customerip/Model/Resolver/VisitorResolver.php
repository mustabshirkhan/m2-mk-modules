<?php

namespace MkMage\Customerip\Model\Resolver;

use Magento\Customer\Model\Visitor as VisitorModel;
use MkMage\Customerip\Model\Resolver\VisitorResolverModel as VisitorModRes;
use Magento\Framework\DataObject;
use Magento\Framework\GraphQl\Config\Element\Field;
use Magento\Framework\GraphQl\Exception\GraphQlInputException;
use Magento\Framework\GraphQl\Query\ResolverInterface;
use Magento\Framework\GraphQl\Schema\Type\ResolveInfo;
use Magento\Framework\Stdlib\DateTime;
use Magento\Customer\Model\CustomerFactory;
class VisitorResolver implements ResolverInterface
{
    public function __construct(private VisitorModRes $visitorModel, private CustomerFactory $customerFactory, private \Magento\Customer\API\CustomerRepositoryInterface $customerRepository
    )
    {

    }

    /**
     * @inheritdoc
     */
    public function resolve(Field $field, $context, ResolveInfo $info, array $value = null, array $args = null)
    {
        try {
            $output = [];
            if(isset($args['input']['customer_email'])){

                $customer  = $this->customerRepository->get($args['input']['customer_email'],1);
                $args['input']['customer_id'] = $customer->getId();
            }

            $output['visitor'] = $this->_prepareDataToSave($args);
        } catch (Exception $e) {
            throw $this->errorMessageFormatter->getFormatted(
                $e,
                __('Unable to add order notes'),
                'Unable to add order notes',
                $field,
                $context,
                $info
            );
        }
        return $output;
    }

    public function _prepareDataToSave(array $args): array
    {
        $data = [
            "customer_id" => isset($args['input']['customer_id']) ? $args['input']['customer_id'] : null,
            "customer_ip" => isset($args['input']['ip']) ? $args['input']['ip'] : null,
            "last_visit_at" => (new \DateTime())->format(DateTime::DATETIME_PHP_FORMAT)
        ];
        $visitor = $this->visitorModel->create();
        $visitor->setData($data);
//        $visitor->setCustomerId($data['customer_id']);
//        $visitor->setCustomerIp($data['customer_ip']);
//        $visitor->setLastVisitAt($data['last_visit_at']);
        $visitor->save();
        return $visitor->getData();
    }
}
