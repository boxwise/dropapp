<?php

use Phinx\Migration\AbstractMigration;

class AddLanguages extends AbstractMigration
{
    public function up(): void
    {
        $this->execute(
            '
INSERT INTO languages
  (id,code,name,seq,rtl)
VALUES
  (17,"it","Italian",17,0),
  (18,"tr","Turkish",18,0);'
        );
    }

    public function down(): void
    {
        $this->execute('DELETE FROM languages WHERE id IN (17, 18);');
    }
}
