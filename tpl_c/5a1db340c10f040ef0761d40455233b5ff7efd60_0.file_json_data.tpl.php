<?php
/* Smarty version 5.6.0, created on 2025-11-17 10:42:14
  from 'file:json_data.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691aedf6986c04_90639259',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '5a1db340c10f040ef0761d40455233b5ff7efd60' => 
    array (
      0 => 'json_data.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_691aedf6986c04_90639259 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl';
if ($_smarty_tpl->getValue('data') != '') {
echo $_smarty_tpl->getValue('data');?>

<?php }
if ((true && ($_smarty_tpl->hasVariable('error') && null !== ($_smarty_tpl->getValue('error') ?? null))) && $_smarty_tpl->getValue('error') != '') {
echo $_smarty_tpl->getValue('error');?>

<?php }
}
}
