<?php

namespace Level51\DataDocuments\Tests;

use Level51\DataDocuments\DataDocumentStore;
use SilverStripe\Dev\SapphireTest;

class DataDocumentExtensionTest extends SapphireTest
{
    protected $usesDatabase = true;

    protected static $extra_dataobjects = [DocumentRecord::class];

    public function testSynchronizesTheDocumentThroughTheOrmLifecycle(): void
    {
        $record = new DocumentRecord();
        $record->store = $this->createMock(DataDocumentStore::class);
        $writes = [];
        $record->store->method('write')->willReturnCallback(
            static function (string $id, array $document, array $options) use (&$writes): void {
                $writes[] = [$id, $document, $options];
            }
        );

        $record->Title = 'Original';
        $id = (string) $record->write();
        $record->Title = 'Updated';
        $record->write();
        $record->write(); // A skipped ORM write still synchronizes relation-only changes.
        $record->syncEnabled = false;
        $record->Title = 'Private';
        $record->write();

        $this->assertSame([
            [$id, ['title' => 'Original'], ['merge' => true]],
            [$id, ['title' => 'Updated'], ['merge' => true]],
            [$id, ['title' => 'Updated'], ['merge' => true]],
        ], $writes);
        $record->store->expects($this->once())->method('delete')->with($id);
        $record->delete();
    }
}
