<?php

declare(strict_types=1);

namespace Nip\Controllers\Tests\Fixtures\Forms;

use Nip\Form\Form;

class NameForm extends Form
{
    public function initialize()
    {
        parent::initialize();
        $this->add('name', 'Name');
    }
}
