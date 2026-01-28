<?php
declare(strict_types=1);

namespace OCA\ClubSuiteDonations\Migration;

use Closure;
use OCP\DB\ISchemaWrapper;
use OCP\Migration\IOutput;
use OCP\Migration\SimpleMigrationStep;

class Version20260104_Initial extends SimpleMigrationStep {
    public function changeSchema(IOutput $output, \Closure $schemaClosure, array $options): ?ISchemaWrapper {
        /** @var ISchemaWrapper $schema */
        $schema = $schemaClosure();

        if (!$schema->hasTable('clubsuite_donations')) {
            $table = $schema->createTable('clubsuite_donations');
            $table->addColumn('id', 'integer', [
                'autoincrement' => true,
                'notnull' => true,
            ]);
            $table->addColumn('user_id', 'string', [
                'notnull' => true,
                'length' => 64,
            ]);
            $table->addColumn('amount', 'decimal', [
                'notnull' => true,
                'precision' => 10,
                'scale' => 2,
            ]);
            $table->addColumn('date', 'datetime', [
                'notnull' => true,
            ]);
            $table->addColumn('purpose', 'string', [
                'notnull' => false,
                'length' => 255,
            ]);
            $table->addColumn('receipt_id', 'integer', [
                'notnull' => false,
            ]);
            $table->addColumn('created_at', 'datetime', [
                'notnull' => true,
            ]);
            $table->setPrimaryKey(['id']);
        }

        if (!$schema->hasTable('clubsuite_receipts')) {
            $table = $schema->createTable('clubsuite_receipts');
            $table->addColumn('id', 'integer', [
                'autoincrement' => true,
                'notnull' => true,
            ]);
            $table->addColumn('donation_id', 'integer', [
                'notnull' => true,
            ]);
            $table->addColumn('receipt_number', 'string', [
                'notnull' => true,
                'length' => 64,
            ]);
            $table->addColumn('issued_at', 'datetime', [
                'notnull' => true,
            ]);
            $table->addColumn('pdf_file_id', 'string', [
                'notnull' => false,
                'length' => 128,
            ]);
            $table->setPrimaryKey(['id']);
        }

        return $schema;
    }
}
