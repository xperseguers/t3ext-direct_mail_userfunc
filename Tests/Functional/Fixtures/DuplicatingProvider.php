<?php

declare(strict_types=1);

namespace Causal\DirectMailUserfunc\Tests\Functional\Fixtures;

/**
 * Provider returning the same recipients several times, as business logic joining
 * multiple sources typically does.
 */
class DuplicatingProvider
{
    public function getRecipients(array &$params, mixed $pObj): void
    {
        $params['lists']['tt_address'] = [10, 11, 10];
        $params['lists']['fe_users'] = [20, 20];
        $params['lists']['PLAINLIST'] = [
            ['name' => 'Jane Doe', 'email' => 'jane@example.org'],
            ['name' => 'Jane Doe', 'email' => 'jane@example.org'],
            ['name' => 'John Doe', 'email' => 'john@example.org'],
        ];
    }
}
