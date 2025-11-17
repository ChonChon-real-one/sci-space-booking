<?php
/* Smarty version 5.6.0, created on 2025-11-17 15:10:11
  from 'file:Controls/DateSetup.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691b2cc3b6dd27_39168502',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '7215e8a08a289c628f556838d2cb0e7a95c55235' => 
    array (
      0 => 'Controls/DateSetup.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_691b2cc3b6dd27_39168502 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Controls';
echo '<script'; ?>
 type="text/javascript">
    $(function() {
        let $controlId = $("#<?php echo $_smarty_tpl->getValue('ControlId');?>
");
        let $altId = $("#<?php echo $_smarty_tpl->getValue('AltId');?>
");

        <?php if ($_smarty_tpl->getValue('MinDate')) {?>
            var minDate = "<?php echo $_smarty_tpl->getValue('MinDate')->format('Y-m-d');?>
"
            $controlId.attr('min', minDate);
        <?php }?>

        <?php if ($_smarty_tpl->getValue('MaxDate')) {?>
            var maxDate = "<?php echo $_smarty_tpl->getValue('MaxDate')->AddDays(1)->format('Y-m-d');?>
"
            $controlId.attr('max', maxDate);
        <?php }?>

        <?php if ($_smarty_tpl->getValue('DefaultDate')) {?>
            var defaultDate = "<?php echo $_smarty_tpl->getValue('DefaultDate')->format('Y-m-d');?>
";
            $controlId.val(defaultDate);

        <?php }?>

        <?php if ($_smarty_tpl->getValue('AltId') != '') {?>
            $controlId.on('change', function() {
                var dateVal = $controlId.val();
                $altId.val(dateVal);
            });
        <?php }?>
    });
<?php echo '</script'; ?>
>
<?php }
}
