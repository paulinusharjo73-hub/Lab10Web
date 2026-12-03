<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Aplikasi Modular</title>
<style>
    body { font-family: Arial, sans-serif; margin: 0; }
    header { background: #2c3e50; color: #fff; padding: 12px 20px; }
    header h1 { margin: 0; font-size: 20px; }
    .layout { display: flex; min-height: 70vh; }
    nav { width: 200px; background: #ecf0f1; padding: 15px; }
    nav a { display: block; padding: 6px 0; color: #2c3e50; text-decoration: none; }
    nav a:hover { text-decoration: underline; }
    main { flex: 1; padding: 20px; }
    table.data { border-collapse: collapse; width: 100%; }
    table.data th, table.data td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
    .flash { background: #e8f6e8; border: 1px solid #9c9; padding: 8px; margin-bottom: 12px; }
    footer { background: #ecf0f1; text-align: center; padding: 10px; font-size: 13px; }
    textarea, input[type=text] { width: 320px; }
</style>
</head>
<body>
<header><h1>Aplikasi Modular PHP</h1></header>
<div class="layout">
<?php include __DIR__ . "/sidebar.php"; ?>
<main>
<?php if (!empty($_SESSION["flash"])): ?>
    <div class="flash"><?= e($_SESSION["flash"]) ?></div>
    <?php unset($_SESSION["flash"]); ?>
<?php endif; ?>
