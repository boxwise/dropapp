<?php

use Phinx\Migration\AbstractMigration;

class AddLanguages extends AbstractMigration
{
    public function up(): void
    {
        // Setting a non-NULL code would expose languages as app translation languages in library/lib/translate.php
        $this->execute(
            '
INSERT INTO languages
  (id,code,name,seq,rtl)
VALUES
  (17,NULL,"Italian",17,0),
  (18,NULL,"Turkish",18,0);'
        );
    }

    public function down(): void
    {
        $this->execute('DELETE FROM languages WHERE id IN (17, 18);');
    }
}
