<?php

namespace MkMage\FlashShipping\Helper;

use Magento\Framework\App\Filesystem\DirectoryList;
use MkMage\FlashShipping\Model\Mail\TransportBuilder;
use Magento\Framework\Translate\Inline\StateInterface;
use Magento\Store\Model\StoreManagerInterface;

class PrintLabelEmail
{
    /**
     * @var TransportBuilder
     */
    protected $transportBuilder;

    /**
     * @var StateInterface
     */
    protected $inlineTranslation;

    /**
     * @var StoreManagerInterface
     */
    protected $storeManager;

    /**
     * @var DirectoryList
     */
    protected $directoryList;

    public function __construct(
        TransportBuilder      $transportBuilder,
        StateInterface        $inlineTranslation,
        StoreManagerInterface $storeManager,
        DirectoryList         $directoryList
    )
    {
        $this->transportBuilder = $transportBuilder;
        $this->inlineTranslation = $inlineTranslation;
        $this->storeManager = $storeManager;
        $this->directoryList = $directoryList;
    }

    public function sendEmailWithAttachment(string $email, string $fileName, string $pno): bool
    {
        $pdfFilePath = $this->directoryList->getPath('pub') . '/FlashPrintLabels/' . $fileName;
        $pdfFileName = $fileName;
        $pdfContent = file_get_contents($pdfFilePath);
        $this->inlineTranslation->suspend();

        try {
            $this->transportBuilder
                ->setTemplateIdentifier('flashshipping_printlabel_email')
                ->setTemplateOptions(['area' => 'frontend', 'store' => $this->storeManager->getStore()->getId()])
                ->setTemplateVars(["emailSubject" => "Print Label - Pno: " . $pno, "emailContent" => "PFA,"])
                ->setFrom(['email' => 'noreply@tjm.com.au', 'name' => 'Wandara'])
                ->addTo($email, '')
                ->addAttachment($pdfContent, $pdfFileName);
            $transport = $this->transportBuilder->getTransport();
            $transport->sendMessage();
        } catch (MailException $e) {
            // Handle exception here
        }

        $this->inlineTranslation->resume();
        return true;
    }
}
