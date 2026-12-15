<?php

declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

final class NewManageBeneficiariesMenu extends AbstractMigration
{
    public function up(): void
    {
        $this->execute("
            UPDATE `cms_functions` SET `title_en` = 'Manage Beneficiaries v2', `include` = 'new_manage_beneficiaries' WHERE `id` = '118';
        ");
        $this->execute("
            UPDATE `cms_functions` SET `title_en` = 'Add Beneficiary v2', `include` = 'new_add_beneficiary' WHERE `id` = '158';
        ");
    }

    public function down(): void
    {
        $this->execute("
            UPDATE `cms_functions` SET `title_en` = 'Manage Beneficiaries', `include` = 'people' WHERE `id` = '118';
        ");
        $this->execute("
            UPDATE `cms_functions` SET `title_en` = 'Add Beneficiary', `include` = 'people_add' WHERE `id` = '158';
        ");
    }
}
