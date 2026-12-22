<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class NewGiveAllMenu extends AbstractMigration
{
    public function up(): void
    {
        $this->execute("
            UPDATE `cms_functions` SET `title_en` = 'Give Credit <span>To</span> All v2' WHERE `id` = '92';
        ");
    }

    public function down(): void
    {
        $this->execute("
            UPDATE `cms_functions` SET `title_en` = 'Give Tokens <span>To</span> All' WHERE `id` = '92';
        ");
    }
}
