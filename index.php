<?php
require_once 'assets/php/conexao.php';

$toposIndex   = $pdo->query("SELECT * FROM site_topos ORDER BY ordem ASC, id ASC")->fetchAll() ?: [];
$sessoesIndex = $pdo->query("SELECT * FROM site_sessoes ORDER BY ordem ASC, id ASC")->fetchAll() ?: [];

include 'assets/php/topoindex.php';
include 'assets/php/sobre.php';
include 'assets/php/modal.php';
include 'assets/php/footer.php';
?>