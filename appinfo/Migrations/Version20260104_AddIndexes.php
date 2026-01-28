<?php
declare(strict_types=1);

namespace OCA\ClubSuiteDonations\Migration;

use Closure;
use OCP\DB\ISchemaWrapper;
use OCP\Migration\IOutput;
use OCP\Migration\SimpleMigrationStep;

class Version20260104_AddIndexes extends SimpleMigrationStep {
    public function changeSchema(IOutput $output, \Closure $schemaClosure, array $options): ?ISchemaWrapper {
        /** @var ISchemaWrapper $schema */
        $schema = $schemaClosure();
        
        if ($schema->hasTable('clubsuite_donations')) {
            $table = $schema->getTable('clubsuite_donations');
            if (!$table->hasIndex('idx_donations_user')) {
                $table->addIndex(['user_id'], 'idx_donations_user');
            }
            if (!$table->hasIndex('idx_donations_date')) {
                $table->addIndex(['date'], 'idx_donations_date');
            }
        }
        
        return $schema;
    }
}
