<?php

declare(strict_types=1);

namespace Cascade\Questionnaire\Model\ResourceModel\Submission;

use Cascade\Questionnaire\Model\ResourceModel\Submission as SubmissionResource;
use Cascade\Questionnaire\Model\Submission;
use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected function _construct(): void
    {
        $this->_init(Submission::class, SubmissionResource::class);
    }
}
