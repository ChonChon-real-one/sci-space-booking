<?php
/* Smarty version 5.6.0, created on 2025-11-17 10:42:43
  from 'file:Controls/DatePickerSetup.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691aee13a53560_91994683',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'de8a39456be8a0d92d88b13885ffb573e0112a1d' => 
    array (
      0 => 'Controls/DatePickerSetup.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_691aee13a53560_91994683 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Controls';
$_smarty_tpl->getSmarty()->getRuntime('TplFunction')->registerTplFunctions($_smarty_tpl, array (
  'datePickerDateFormat' => 
  array (
    'compiled_filepath' => 'C:\\xampp\\htdocs\\app\\tpl_c\\de8a39456be8a0d92d88b13885ffb573e0112a1d_0.file_DatePickerSetup.tpl.php',
    'uid' => 'de8a39456be8a0d92d88b13885ffb573e0112a1d',
    'call_name' => 'smarty_template_function_datePickerDateFormat_1082542878691aee139b6bb9_11329481',
  ),
));
echo '<script'; ?>
>
    function initFlatpickr(selector, config) {
        flatpickr(selector, config);
    }

    $(document).ready(function() {
    const hasTimepicker = <?php if ($_smarty_tpl->getValue('HasTimepicker')) {?>true<?php } else { ?>false<?php }?>;
    const dateFormat = "<?php echo $_smarty_tpl->getValue('DateFormat');?>
" + (hasTimepicker ? " <?php echo $_smarty_tpl->getValue('TimeFormat');?>
" : "");

    const config = {
        inline: <?php if ((($tmp = $_smarty_tpl->getValue('Inline') ?? null)===null||$tmp==='' ? false ?? null : $tmp)) {?>true<?php } else { ?>false<?php }?>,
        enableTime: hasTimepicker,
        noCalendar: <?php if ((($tmp = $_smarty_tpl->getValue('NoCalendar') ?? null)===null||$tmp==='' ? false ?? null : $tmp)) {?>true<?php } else { ?>false<?php }?>,
        dateFormat: dateFormat,
        locale: {
            weekdays: {
                shorthand: <?php echo $_smarty_tpl->getValue('DayNamesShort');?>
,
                longhand: <?php echo $_smarty_tpl->getValue('DayNames');?>

            },
            months: {
                shorthand: <?php echo $_smarty_tpl->getValue('MonthNamesShort');?>
,
                longhand: <?php echo $_smarty_tpl->getValue('MonthNames');?>

            },
            firstDayOfWeek: <?php echo (($tmp = $_smarty_tpl->getValue('FirstDay') ?? null)===null||$tmp==='' ? 0 ?? null : $tmp);?>

        },
        showMonths: <?php echo (($tmp = $_smarty_tpl->getValue('NumberOfMonths') ?? null)===null||$tmp==='' ? 1 ?? null : $tmp);?>
,
        weekNumbers: <?php if ($_smarty_tpl->getValue('ShowWeekNumbers')) {?>true<?php } else { ?>false<?php }?>,
        defaultDate: <?php if ($_smarty_tpl->getValue('DefaultDate')) {
$_smarty_tpl->getSmarty()->getRuntime('TplFunction')->callTemplateFunction($_smarty_tpl, 'datePickerDateFormat', array('date'=>$_smarty_tpl->getValue('DefaultDate')), true);
} else { ?>null<?php }?>,
        minDate: <?php if ($_smarty_tpl->getValue('MinDate')) {
$_smarty_tpl->getSmarty()->getRuntime('TplFunction')->callTemplateFunction($_smarty_tpl, 'datePickerDateFormat', array('date'=>$_smarty_tpl->getValue('MinDate')), true);
} else { ?>null<?php }?>,
        maxDate: <?php if ($_smarty_tpl->getValue('MaxDate')) {
$_smarty_tpl->getSmarty()->getRuntime('TplFunction')->callTemplateFunction($_smarty_tpl, 'datePickerDateFormat', array('date'=>$_smarty_tpl->getValue('MaxDate')->AddDays(1)), true);
} else { ?>null<?php }?>,
        onChange: <?php echo $_smarty_tpl->getValue('OnSelect');?>
,
    };

    <?php if ($_smarty_tpl->getValue('AltId') != '') {?>
        config.altInput = true;
        config.altFormat = "<?php echo strtr((string)$_smarty_tpl->getValue('AltFormat'), array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));?>
";
    <?php }?>

    // If the control is inside a collapse
    const $collapse = $("#<?php echo $_smarty_tpl->getValue('ControlId');?>
").closest('.collapse');
    if ($collapse.length > 0) {
        $collapse.on('shown.bs.collapse', function() {
            initFlatpickr("#<?php echo $_smarty_tpl->getValue('ControlId');?>
", config);
        });
        // If the collapse is already visible upon loading
        if ($collapse.hasClass('show')) {
            initFlatpickr("#<?php echo $_smarty_tpl->getValue('ControlId');?>
", config);
        }
    } else {
        // If not collapsed, initialize normally
        initFlatpickr("#<?php echo $_smarty_tpl->getValue('ControlId');?>
", config);
    }

    <?php if ($_smarty_tpl->getValue('AltId') != '') {?>
        $("#<?php echo $_smarty_tpl->getValue('ControlId');?>
").on('change', function () {
        if ($(this).val() === '') {
            $("#<?php echo $_smarty_tpl->getValue('AltId');?>
").val('');
        }
        });
    <?php }?>
    });
<?php echo '</script'; ?>
><?php }
/* smarty_template_function_datePickerDateFormat_1082542878691aee139b6bb9_11329481 */
if (!function_exists('smarty_template_function_datePickerDateFormat_1082542878691aee139b6bb9_11329481')) {
function smarty_template_function_datePickerDateFormat_1082542878691aee139b6bb9_11329481(\Smarty\Template $_smarty_tpl,$params) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Controls';
$params = array_merge(array('name'=>'datePickerDateFormat'), $params);
foreach ($params as $key => $value) {
$_smarty_tpl->assign($key, $value);
}
?>

    new Date(<?php echo $_smarty_tpl->getValue('date')->Year();?>
, <?php echo $_smarty_tpl->getValue('date')->Month()-1;?>
, <?php echo $_smarty_tpl->getValue('date')->Day();?>
)
<?php
}}
/*/ smarty_template_function_datePickerDateFormat_1082542878691aee139b6bb9_11329481 */
}
