<?php

namespace MkMage\SalesRepresentative\Helper;

use Exception;
use Magento\Framework\App\Filesystem\DirectoryList;
use Magento\Framework\App\ResponseFactory;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\File\Uploader;
use Magento\Framework\Filesystem;
use Magento\Framework\Message\ManagerInterface;
use Magento\Framework\UrlInterface;
use Magento\Framework\Validator\DataObject;
use MkMage\SalesRepresentative\Helper\ValidateImage;

class ImageUploader
{

    protected $mediaDirectory;

    public function __construct(
        Filesystem               $filesystem,
        private ValidateImage    $validateImage,
        private ManagerInterface $messageManager,
        private ResponseFactory  $responseFactory,
        private UrlInterface     $url

    )
    {
        $this->mediaDirectory = $filesystem->getDirectoryWrite(DirectoryList::MEDIA);
    }

    public function saveImage($imageFile)
    {
        try {
            $dirName = 'MkMage_salesrepresentative/images/';
            $uploader = new Uploader($imageFile);
            $uploader->setAllowedExtensions(['jpg', 'jpeg', 'gif', 'png']);
            $uploader->setAllowRenameFiles(true);
//            $uploader->setFilesDispersion(true);

            if (!$uploader->checkMimeType(['image/png', 'image/jpeg', 'image/gif', 'image/customtype'])) {
                $messge = __('Invalid file format. Allowed formats: JPG, JPEG, GIF, PNG.');
                $this->messageManager->addError($messge);
                $CustomRedirectionUrl = $this->url->getUrl('*/*/edit');
                $this->responseFactory->create()->setRedirect($CustomRedirectionUrl);
            }
            $mediaPath = $this->mediaDirectory->getAbsolutePath($dirName);
            if (!$this->mediaDirectory->isExist($mediaPath)) {

                $this->mediaDirectory->create($mediaPath);
                // Directory has been created
            }
            $result = $uploader->save($mediaPath);

            if ($result) {
                return $dirName . $result['file']; // Return the file path saved in the media folder
            }
        } catch (Exception $e) {
            return false;
        }

        return false;
    }
}
