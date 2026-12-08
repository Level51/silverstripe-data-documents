<?php

namespace Level51\DataDocuments\Tests;

use Level51\DataDocuments\DataDocument;
use Level51\DataDocuments\DataDocumentStore;
use SilverStripe\Dev\TestOnly;
use SilverStripe\ORM\DataObject;

class DocumentRecord extends DataObject implements DataDocument, TestOnly
{
    private static $table_name = 'TestDataDocument';

    private static $db = ['Title' => 'Varchar'];

    public DataDocumentStore $store;

    public bool $syncEnabled = true;

    public function canCommit(): bool
    {
        return $this->syncEnabled;
    }

    public function getDocument(): array
    {
        return ['title' => $this->Title];
    }

    public function getDocumentStore(): DataDocumentStore
    {
        return $this->store;
    }

    public function getDocumentWriteOptions(): array
    {
        return ['merge' => true];
    }
}
