<?php
/* Smarty version 5.6.0, created on 2025-11-17 16:00:05
  from 'file:Reservation/pdf_libraries.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691b38759098d1_09500148',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '54db2484fc5de2aa43cef3e4a3b0f41b3ff41652' => 
    array (
      0 => 'Reservation/pdf_libraries.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_691b38759098d1_09500148 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Reservation';
echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"jsPDF/jspdf.umd.min.js"), $_smarty_tpl);?>

<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"jsPDF/jspdf.plugin.autotable.min.js"), $_smarty_tpl);
}
}
