<?php

namespace MkMage\SalesRepresentative\Helper;

use Magento\Framework\Validator\DataObject;

class ValidateImage
{
    public function __construct(
        private DataObject $validator
    )
    {
    }

    public function validateImage($imageData)
    {
        $errors = [];
        $validators = ['jpg', 'jpeg', 'gif', 'png'];
        $size = $this->validator->getImageSize($imageData['tmp_name']);

        if (!in_array($size['fileExtension'], $validators)) {
            $errors[] = 'Invalid file format. Allowed formats: JPG, JPEG, GIF, PNG.';
        }

        if ($size['fileSize'] > 2097152) { // 2 MB
            $errors[] = 'File size should be less than 2MB.';
        }

        return $errors;
    }
}
