<?php
/* Smarty version 5.6.0, created on 2025-11-17 15:30:19
  from 'file:Admin/Resources/manage_resources_capacity.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691b317b7cc6a2_16011564',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'd330a871258c707700f58a628b124b4368817c66' => 
    array (
      0 => 'Admin/Resources/manage_resources_capacity.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_691b317b7cc6a2_16011564 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Admin\\Resources';
?><div class="maxParticipants"
	 data-value="<?php echo $_smarty_tpl->getValue('resource')->GetMaxParticipants();?>
">
	<?php if ($_smarty_tpl->getValue('resource')->HasMaxParticipants()) {?>
		<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceCapacity','args'=>$_smarty_tpl->getValue('resource')->GetMaxParticipants()), $_smarty_tpl);?>

	<?php } else { ?>
		<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceCapacityNone'), $_smarty_tpl);?>

	<?php }?>
</div>
<?php }
}
