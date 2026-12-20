<?php

declare(strict_types=1);

namespace Causal\DirectMailUserfunc\Tests\Functional\EventListener;

use DirectMailTeam\DirectMail\Event\DmailCompileMailGroupEvent;
use DirectMailTeam\DirectMail\Event\RecipientListCompileMailGroupEvent;
use PHPUnit\Framework\Attributes\Test;
use Psr\EventDispatcher\EventDispatcherInterface;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

/**
 * Functional test cases for class \Causal\DirectMailUserfunc\EventListener\DirectMailEventListener,
 * exercised through the PSR-14 events dispatched by EXT:direct_mail.
 */
class DirectMailEventListenerTest extends FunctionalTestCase
{
    protected array $testExtensionsToLoad = [
        'friendsoftypo3/tt-address',
        'directmailteam/direct-mail',
        'causal/direct_mail_userfunc',
    ];

    protected array $coreExtensionsToLoad = [
        'dashboard',
        'extensionmanager',
        'filelist',
        'lowlevel',
        'recycler',
        'scheduler',
        'tstemplate',
    ];

    protected array $configurationToUseInTestInstance = [
        'EXTENSIONS' => [
            'direct_mail_userfunc' => [
                'makeEntriesUnique' => '1',
                'enableSamples' => '0',
            ],
        ],
    ];

    protected function setUp(): void
    {
        parent::setUp();
        $this->importCSVDataSet(__DIR__ . '/../Fixtures/sys_dmail_group.csv');
    }

    #[Test]
    public function recipientsOfUserFunctionGroupAreAddedToCompiledLists(): void
    {
        $lists = $this->compileGroups([1]);

        self::assertSame([4], $lists['tt_address']);
        self::assertSame([1], $lists['fe_users']);
        self::assertSame(
            [
                ['name' => 'John Doo #0', 'email' => 'john.doo-0@gmail.com'],
                ['name' => 'John Doo #1', 'email' => 'john.doo-1@gmail.com'],
                ['name' => 'John Doo #2', 'email' => 'john.doo-2@gmail.com'],
            ],
            array_values($lists['PLAINLIST'])
        );
    }

    #[Test]
    public function userParametersAreForwardedToTheProvider(): void
    {
        self::assertCount(3, $this->compileGroups([1])['PLAINLIST']);
        // The sample provider falls back to 2 recipients without any parameter
        self::assertCount(2, $this->compileGroups([2])['PLAINLIST']);
    }

    #[Test]
    public function multipleGroupsAreMergedWithExistingRecipients(): void
    {
        $lists = $this->compileGroups([1, 2], ['tt_address' => [99], 'fe_users' => [], 'PLAINLIST' => []]);

        self::assertSame([99, 4, 4], $lists['tt_address']);
        self::assertCount(5, $lists['PLAINLIST']);
    }

    #[Test]
    public function otherTypesOfGroupsAreIgnored(): void
    {
        $lists = $this->compileGroups([5]);

        self::assertSame([], $lists);
    }

    #[Test]
    public function unknownProviderYieldsNoRecipient(): void
    {
        $lists = $this->compileGroups([4]);

        self::assertSame([], $lists['tt_address']);
        self::assertSame([], $lists['fe_users']);
        self::assertSame([], $lists['PLAINLIST']);
    }

    #[Test]
    public function duplicateRecipientsAreRemovedWhenConfigured(): void
    {
        $lists = $this->compileGroups([3]);

        self::assertSame([10, 11], array_values($lists['tt_address']));
        self::assertSame([20], array_values($lists['fe_users']));
        self::assertSame(
            [
                ['name' => 'Jane Doe', 'email' => 'jane@example.org'],
                ['name' => 'John Doe', 'email' => 'john@example.org'],
            ],
            array_values($lists['PLAINLIST'])
        );
    }

    #[Test]
    public function duplicateRecipientsAreKeptWhenNotConfigured(): void
    {
        $GLOBALS['TYPO3_CONF_VARS']['EXTENSIONS']['direct_mail_userfunc']['makeEntriesUnique'] = '0';

        $lists = $this->compileGroups([3]);

        self::assertSame([10, 11, 10], $lists['tt_address']);
        self::assertCount(3, $lists['PLAINLIST']);
    }

    #[Test]
    public function recipientListModuleEventIsHandledWithTheGroupRecord(): void
    {
        $group = $this->getConnectionPool()->getConnectionForTable('sys_dmail_group')
            ->select(['*'], 'sys_dmail_group', ['uid' => 1])->fetchAssociative();
        self::assertIsArray($group);

        $event = new RecipientListCompileMailGroupEvent([], $group);
        $event = $this->get(EventDispatcherInterface::class)->dispatch($event);

        self::assertSame([4], $event->getIdLists()['tt_address']);
        self::assertCount(3, $event->getIdLists()['PLAINLIST']);
    }

    /**
     * @param int[] $groupUids
     * @param array<string, array> $idLists
     * @return array<string, array>
     */
    private function compileGroups(array $groupUids, array $idLists = []): array
    {
        $event = new DmailCompileMailGroupEvent($idLists, $groupUids);
        $event = $this->get(EventDispatcherInterface::class)->dispatch($event);

        return $event->getIdLists();
    }
}
