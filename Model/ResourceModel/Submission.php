<?php

declare(strict_types=1);

namespace Cascade\Questionnaire\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class Submission extends AbstractDb
{
    protected function _construct(): void
    {
        $this->_init('cd_questionnaire_submission', 'entity_id');
    }
}
