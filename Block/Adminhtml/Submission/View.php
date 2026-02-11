<?php

declare(strict_types=1);

namespace Cascade\Questionnaire\Block\Adminhtml\Submission;

use Cascade\Questionnaire\Api\Data\SubmissionInterface;
use Cascade\Questionnaire\Api\SubmissionRepositoryInterface;
use Magento\Backend\Block\Template;
use Magento\Backend\Block\Template\Context;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Serialize\Serializer\Json;

class View extends Template
{
    private ?SubmissionInterface $submission = null;

    public function __construct(
        Context $context,
        private readonly SubmissionRepositoryInterface $submissionRepository,
        private readonly Json $json,
        array $data = [],
    ) {
        parent::__construct($context, $data);
    }

    public function getSubmission(): ?SubmissionInterface
    {
        if ($this->submission === null) {
            $id = (int) $this->getRequest()->getParam('id');

            try {
                $this->submission = $this->submissionRepository->getById($id);
            } catch (NoSuchEntityException) {
                return null;
            }
        }

        return $this->submission;
    }

    public function getDecodedResponses(): array
    {
        $submission = $this->getSubmission();

        if (!$submission || !$submission->getResponseData()) {
            return [];
        }

        try {
            return $this->json->unserialize($submission->getResponseData());
        } catch (\Exception) {
            return [];
        }
    }

    public function getBackUrl(): string
    {
        return $this->getUrl('*/*/index');
    }
}
