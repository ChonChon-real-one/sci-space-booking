<?php
/* Smarty version 5.6.0, created on 2025-11-17 16:51:01
  from 'file:Calendar/calendar.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691b4465dcaa88_69935802',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '524c6d072c2eb00dcd925094c253e07c28bb8717' => 
    array (
      0 => 'Calendar/calendar.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:Calendar/calendar-page-base.tpl' => 1,
  ),
))) {
function content_691b4465dcaa88_69935802 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Calendar';
if (!(true && ($_smarty_tpl->hasVariable('pageUrl') && null !== ($_smarty_tpl->getValue('pageUrl') ?? null))) || $_smarty_tpl->getValue('pageUrl') == null) {
ob_start();
echo Pages::CALENDAR;
$_prefixVariable1 = ob_get_clean();
$_smarty_tpl->assign('pageUrl', $_prefixVariable1, false, NULL);
}
$_smarty_tpl->assign('pageIdSuffix', "calendar", false, NULL);
$_smarty_tpl->assign('subscriptionTpl', "calendar.subscription.tpl", false, NULL);
$_smarty_tpl->renderSubTemplate("file:Calendar/calendar-page-base.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
