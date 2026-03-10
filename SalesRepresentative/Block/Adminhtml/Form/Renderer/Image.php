<?php

namespace MkMage\SalesRepresentative\Block\Adminhtml\Form\Renderer;

class Image extends \MkMage\SalesRepresentative\Block\Adminhtml\Form\Image
{
    public function getElementHtml()
    {
        $html = '';
        if ($this->getValue()) {
            $url = '/media/' . $this->_getUrl();
            $html = '<div style="" class="avatar-custom-image">';
            $html .= '<a href="' . $url . '" target="_blank">';
            $html .= '<img src="' . $url . '" id="' . $this->getHtmlId() . '_image" title="' . $this->getValue() . '" width="200" height="200" />';
            $html .= '</a></div>';
        }
        $this->setClass('input-file');
        $html .= parent::getElementHtml();
        return $html;
    }
}
