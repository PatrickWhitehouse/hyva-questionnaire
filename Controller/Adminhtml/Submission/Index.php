<?php

declare(strict_types=1);

namespace Cascade\Questionnaire\Controller\Adminhtml\Submission;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;

class Index extends Action
{
    public const ADMIN_RESOURCE = 'Cascade_Questionnaire::submissions';

    public function __construct(
        Context $context,
        private readonly PageFactory $pageFactory,
    ) {
        parent::__construct($context);
    }

    public function execute(): \Magento\Framework\View\Result\Page
    {
        $page = $this->pageFactory->create();
        $page->setActiveMenu('Cascade_Questionnaire::submissions');
        $page->getConfig()->getTitle()->prepend(__('Questionnaire Submissions'));

        return $page;
    }
}
