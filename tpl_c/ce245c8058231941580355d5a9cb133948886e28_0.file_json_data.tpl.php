<?php
/* Smarty version 5.6.0, created on 2025-11-17 15:30:48
  from 'file:json_data.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691b3198d29684_40423311',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'ce245c8058231941580355d5a9cb133948886e28' => 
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
function content_691b3198d29684_40423311 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl';
if ($_smarty_tpl->getValue('data') != '') {
echo $_smarty_tpl->getValue('data');?>

<?php }
if ((true && ($_smarty_tpl->hasVariable('error') && null !== ($_smarty_tpl->getValue('error') ?? null))) && $_smarty_tpl->getValue('error') != '') {
echo $_smarty_tpl->getValue('error');?>

<?php }
}
}
