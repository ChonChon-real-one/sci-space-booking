<?php
/* Smarty version 5.6.0, created on 2025-11-17 10:42:42
  from 'file:Controls/Attributes/SingleLineTextbox.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691aee12b35a23_90893483',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'b468566d22ad0ee6fcc3f0757f44d71924fcd794' => 
    array (
      0 => 'Controls/Attributes/SingleLineTextbox.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_691aee12b35a23_90893483 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Controls\\Attributes';
?><div class="form-group <?php if ((true && ($_smarty_tpl->hasVariable('class') && null !== ($_smarty_tpl->getValue('class') ?? null)))) {
echo $_smarty_tpl->getValue('class');
}?>">
	<label
		class="customAttribute <?php if ((true && ($_smarty_tpl->hasVariable('readonly') && null !== ($_smarty_tpl->getValue('readonly') ?? null))) && $_smarty_tpl->getValue('readonly')) {?>readonly<?php } elseif ((true && ($_smarty_tpl->hasVariable('searchmode') && null !== ($_smarty_tpl->getValue('searchmode') ?? null))) && $_smarty_tpl->getValue('searchmode')) {?>search<?php } else { ?>standard<?php }?> fw-bold"
		for="<?php echo $_smarty_tpl->getValue('attributeId');?>
"><?php echo $_smarty_tpl->getValue('attribute')->Label();
if ($_smarty_tpl->getValue('attribute')->Required() && !$_smarty_tpl->getValue('searchmode')) {?>
			<i class="bi bi-asterisk text-danger align-top text-small"></i>
		<?php }?></label>
	<?php if ((true && ($_smarty_tpl->hasVariable('readonly') && null !== ($_smarty_tpl->getValue('readonly') ?? null))) && $_smarty_tpl->getValue('readonly')) {?>
		<span class="attributeValue <?php echo $_smarty_tpl->getValue('class');?>
"><?php echo $_smarty_tpl->getValue('attribute')->Value();?>
</span>
	<?php } else { ?>
		<div class="position-relative">
			<input id="<?php echo $_smarty_tpl->getValue('attributeId');?>
" name="<?php echo $_smarty_tpl->getValue('attributeName');?>
" value="<?php echo $_smarty_tpl->getValue('attribute')->Value();?>
" class="customAttribute form-control <?php if ((true && ($_smarty_tpl->hasVariable('inputClass') && null !== ($_smarty_tpl->getValue('inputClass') ?? null)))) {
echo $_smarty_tpl->getValue('inputClass');
}?>
		<?php if (!$_smarty_tpl->getValue('searchmode') && $_smarty_tpl->getValue('attribute')->Required()) {?>has-feedback<?php }?>"
				<?php if ($_smarty_tpl->getValue('attribute')->Required() && !$_smarty_tpl->getValue('searchmode')) {?>required="required" <?php }?> />
			<?php if ($_smarty_tpl->getValue('searchmode')) {?>
				<span class="searchclear searchclear-label bi bi-x-circle-fill" ref="<?php echo $_smarty_tpl->getValue('attributeId');?>
"></span>
			<?php }?>
		</div>
	<?php }?>
</div><?php }
}
