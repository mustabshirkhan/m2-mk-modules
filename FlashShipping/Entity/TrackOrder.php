<?php

namespace MkMage\FlashShipping\Entity;

use GuzzleHttp\Client;
use Magento\Framework\App\Config\ScopeConfigInterface;
use MkMage\FlashShipping\Helper\Data;

class TrackOrder
{
    public function __construct(
        private Data $data
    )
    {
    }

    public function trackOrder(string $pno): array
    {
        // TODO: Implement trackOrders Flash api.
        $client = new Client();
        // Make the request
        $response = $client->post($this->data->getBaseUrl() . 'open/v1/orders/' . $pno . '/routes', [
            'headers' => ['Accept-Language' => 'en'],
            'form_params' => $this->preparedRequiredParams(),
        ]);

        // Get the response body as a string
        $body = $response->getBody()->getContents();
        return json_decode($body, true);

        // this response will eb remove once track api start returning response.
//        return [
//            "data" => [
//                "routes" => [
//                    [
//                        "routedAt" => 1523357001,
//                        "routeAction" => "DELIVERY_CONFIRM",
//                        "message" => "พัสดุของคุณถูกเซ็นรับแล้ว เซ็นรับโดย TH0101"
//                    ],
//                    [
//                        "routedAt" => 1523356924,
//                        "routeAction" => "DELIVERY_TICKET_CREATION_SCAN",
//                        "message" => "มีพัสดุรอการนำส่ง กรุณารอการติดต่อจากเจ้าหน้าที่ Flash Exp"
//                    ],
//                    [
//                        "routedAt" => 1523356560,
//                        "routeAction" => "SHIPMENT_WAREHOUSE_SCAN",
//                        "message" => "พัสดุของคุณอยู่ที่ กทม. จะถูกส่งไปยัง จตุโ"
//                    ],
//                    [
//                        "routedAt" => 1523356029,
//                        "routeAction" => "RECEIVED",
//                        "message" => "zhao=DC พนักงานเข้ารับพัสดุแล้ว",
//                    ],
//                ]
//
//            ]
//        ];
    }

    public function preparedRequiredParams(): array
    {
        return $this->data->buildRequestParam($this->data->getCredentials());

    }

}
