<?php

declare(strict_types=1);

namespace Cascade\Questionnaire\Controller\Adminhtml\Submission;

use Cascade\Questionnaire\Api\SubmissionRepositoryInterface;
use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\View\Result\PageFactory;

class View extends Action
{
    public const ADMIN_RESOURCE = 'Cascade_Questionnaire::submissions';

    public function __construct(
        Context $context,
        private readonly PageFactory $pageFactory,
        private readonly SubmissionRepositoryInterface $submissionRepository,
    ) {
        parent::__construct($context);
    }

    public function execute(): \Magento\Framework\View\Result\Page|\Magento\Framework\Controller\Result\Redirect
    {
        $id = (int) $this->getRequest()->getParam('id');

        try {
            $submission = $this->submissionRepository->getById($id);
        } catch (NoSuchEntityException) {
            $this->messageManager->addErrorMessage(__('This submission no longer exists.'));

            return $this->resultRedirectFactory->create()->setPath('*/*/index');
        }

        $page = $this->pageFactory->create();
        $page->setActiveMenu('Cascade_Questionnaire::submissions');
        $page->getConfig()->getTitle()->prepend(
            __('Submission #%1', $submission->getEntityId()),
        );

        return $page;
    }
}
