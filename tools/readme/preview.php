<?php
ob_start(); require __DIR__ . '/../../tests/module.php'; ob_end_clean();
$_POST=[];Shop::$mode=1;$module->context->employee->editable=true;$module->context->language->iso_code='sk';$module->context->language->id=2;
$html = $module->getContent();
$html = str_replace('/modules/jooim_cookie_banner/', 'file://' . realpath(__DIR__ . '/../..') . '/', $html);
file_put_contents(__DIR__ . '/../../docs/manual-admin-preview.html', '<!doctype html><meta charset="utf-8"><style>body{font-family:Arial;margin:20px;background:#f4f8fb}</style>' . $html);
