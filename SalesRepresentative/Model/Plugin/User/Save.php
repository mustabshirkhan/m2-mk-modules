<?php

namespace MkMage\SalesRepresentative\Model\Plugin\User;

use Exception;
use Magento\Backend\Block\Template\Context;
use Magento\Framework\App\ResponseFactory;
use Magento\Framework\Data\FormFactory;
use Magento\Framework\Message\ManagerInterface;
use Magento\Framework\Registry;
use Magento\Framework\UrlInterface;
use Magento\User\Model\User as UserModel;
use MkMage\SalesRepresentative\Model\SalesRepFactory;
use MkMage\SalesRepresentative\Helper\ImageUploader;

class Save
{
    public function __construct(
        private ResponseFactory  $responseFactory,
        private UrlInterface     $url,
        private Context          $context,
        private Registry         $registry,
        private FormFactory      $formFactory,
        private SalesRepFactory  $salesRepFactory,
        private ImageUploader    $imageUploader,
        private ManagerInterface $messageManager,
        array                    $data = []
    )
    {
    }

    public function afterSave(
        UserModel $result
    )
    {
        try {

            $salesRep = $this->salesRepFactory->create();
            $salesRep->load($result->getUserId(), 'user_id');
            $request = $this->prepareSalesRepData($this->context->getRequest()->getParams(), $result->getUserId());
            if (!count($salesRep->getData())) {
                $salesRep->setData($request);
                $salesRep->save();
                return $result;
            }
            $salesRep->addData($request);
            $salesRep->save();
            return $result;
        } catch (Exception $e) {
            return false;
        }

    }

    public function prepareSalesRepData(array $data, $userId): array
    {
        $result = [
            'user_id' => $userId,
        ];
        if (isset($data['status']) && $data['status'] != "") {
            $result['status'] = $data['status'];
        }
        if (isset($data['name']) && !empty($data['name'])) {
            $result['name'] = $data['name'];
        }
        if (isset($data['phone_number']) && !empty($data['phone_number'])) {
            $result['phone_number'] = $data['phone_number'];
        }
        if (isset($_FILES['avatar'])) {
            $imageFile = isset($_FILES['avatar']) ? $_FILES['avatar'] : null;
            $result['avatar'] = $imageFile['name'] ? $this->imageUploader->saveImage($imageFile) : null;

        }
        if (isset($data['additional_info']) && !empty($data['additional_info'])) {
            $result['additional_info'] = $data['additional_info'];
        }
        if (isset($data['salesrep_email']) && !empty($data['salesrep_email'])) {
            $result['salesrep_email'] = $data['salesrep_email'];
        }
        if (isset($data['commission_rate']) && !empty($data['commission_rate'])) {
            $result['commission_rate'] = $data['commission_rate'];
        }
        return $result;
    }
}
