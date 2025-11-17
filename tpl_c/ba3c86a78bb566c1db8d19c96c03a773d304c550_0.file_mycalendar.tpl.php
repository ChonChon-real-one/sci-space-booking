<?php
/* Smarty version 5.6.0, created on 2025-11-17 10:49:40
  from 'file:Calendar/mycalendar.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691aefb4bfc8a4_04322050',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'ba3c86a78bb566c1db8d19c96c03a773d304c550' => 
    array (
      0 => 'Calendar/mycalendar.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:Calendar/calendar-page-base.tpl' => 1,
  ),
))) {
function content_691aefb4bfc8a4_04322050 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Calendar';
ob_start();
echo Pages::MY_CALENDAR;
$_prefixVariable1 = ob_get_clean();
$_smarty_tpl->assign('pageUrl', $_prefixVariable1, false, NULL);
$_smarty_tpl->assign('pageIdSuffix', "my-calendar", false, NULL);
$_smarty_tpl->assign('subscriptionTpl', "mycalendar.subscription.tpl", false, NULL);
$_smarty_tpl->renderSubTemplate("file:Calendar/calendar-page-base.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
