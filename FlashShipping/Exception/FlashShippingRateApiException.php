<?php

namespace MkMage\FlashShipping\Exception;

use MkMage\FlashShipping\Logger\Logger as FlashLogger;

class FlashShippingRateApiException extends \Exception
{
    private FlashLogger $flashLogger;

    public function __construct(string $message = "", int $code = 0, ?\Throwable $previous = null, private $context = [])
    {
        parent::__construct($message, $code, $previous);
        $this->flashLogger = new FlashLogger('FlashShippingLogger');
        $this->flashLogger->pushHandler(new \Monolog\Handler\StreamHandler(BP . '/var/log/FlashShipping.log', FlashLogger::INFO, true));
    }


    /**
     * @return array
     */
    public function getContext(): array
    {
        return $this->context;
    }

    /**
     * This function will iterate the data in error response from FlashShippingApi
     * @return string
     */
    public function getFlashApiErrorMessage(): string
    {
        $errMessage = '';
        if (!isset($this->context['data']) && !$this->context['data']) {
            $errMessage = $this->message;
        } else {
            
            if (count($this->context['data']) <= 1) {
                $errMessage = $this->context['data']['base'][0];
                return $errMessage;
            }
            foreach ($this->context['data'] as $key => $value) {
                if ($key != 'base') {
                    $errMessage = $value[0];
                    break;
                }
            }
        }

        return $errMessage;
    }

    /**
     * @return void
     */
    public function logError(): void
    {
        $this->flashLogger->info("Flash Shipping Rate Exception: " . json_encode($this->context));
    }


}
