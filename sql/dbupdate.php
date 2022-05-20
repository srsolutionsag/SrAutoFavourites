<#1>
<?php
/** @var $ilDB ilDBInterface */
$table = 'srautofav_config';
if (!$ilDB->tableExists($table)) {
    $ilDB->createTable($table, [
        'identifier' => [
            'notnull' => '1',
            'type' => 'text',
            'length' => '250',
        ],
        'value' => [
            'notnull' => '1',
            'type' => 'text',
            'length' => '4000',
        ],
    ]);

    $ilDB->addPrimaryKey($table, ['identifier']);
}
?>
