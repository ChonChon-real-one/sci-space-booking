<?php
/* Smarty version 5.6.0, created on 2025-11-17 15:12:21
  from 'file:wait-box.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691b2d45412e99_81351587',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '58c4030fcb41121dcd8d6fb2e65546ae90cd854f' => 
    array (
      0 => 'wait-box.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_691b2d45412e99_81351587 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl';
?><div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content">
        <div class="modal-body">
            <div id="wait-box" class="text-center">
                <h3><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>$_smarty_tpl->getValue('translateKey')), $_smarty_tpl);?>
</h3>
                <div class="spinner-border text-secondary" style="width: 3rem; height: 3rem;" role="status"></div>
            </div>
        </div>
    </div>
</div><?php }
}
