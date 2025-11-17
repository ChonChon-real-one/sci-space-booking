<?php
/* Smarty version 5.6.0, created on 2025-11-17 10:28:34
  from 'file:javascript-includes.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691aeac2563a10_60544200',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '88fa13f83d04f704e784b2f712e499bfb217ae68' => 
    array (
      0 => 'javascript-includes.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_691aeac2563a10_60544200 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl';
if ((true && ($_smarty_tpl->hasVariable('UseLocalJquery') && null !== ($_smarty_tpl->getValue('UseLocalJquery') ?? null))) && $_smarty_tpl->getValue('UseLocalJquery')) {?>
    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/lodash.4.6.13.min.js"), $_smarty_tpl);?>

    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/moment.min.js"), $_smarty_tpl);?>

    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/jquery.form-3.09.min.js"), $_smarty_tpl);?>

    <?php if ((true && ($_smarty_tpl->hasVariable('Qtip') && null !== ($_smarty_tpl->getValue('Qtip') ?? null))) && $_smarty_tpl->getValue('Qtip')) {?>
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/jquery.qtip.min.js"), $_smarty_tpl);?>

    <?php }?>
    <?php if ((true && ($_smarty_tpl->hasVariable('Validator') && null !== ($_smarty_tpl->getValue('Validator') ?? null))) && $_smarty_tpl->getValue('Validator')) {?>
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/bootstrapvalidator/bootstrapValidator.min.js"), $_smarty_tpl);?>

    <?php }?>
    <?php if ((true && ($_smarty_tpl->hasVariable('Trumbowyg') && null !== ($_smarty_tpl->getValue('Trumbowyg') ?? null))) && $_smarty_tpl->getValue('Trumbowyg')) {?>
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/rawcdn.githack.com/RickStrahl/jquery-resizable/0.35/dist/jquery-resizable.min.js"), $_smarty_tpl);?>

        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/purify.min.js"), $_smarty_tpl);?>

        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/trumbowyg/cdnjs.cloudflare.com/2.27.3/trumbowyg.min.js"), $_smarty_tpl);?>

        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/trumbowyg/cdnjs.cloudflare.com/2.27.3/plugins/resizimg/trumbowyg.resizimg.min.js"), $_smarty_tpl);?>

    <?php }?>
    <?php if ((true && ($_smarty_tpl->hasVariable('DataTable') && null !== ($_smarty_tpl->getValue('DataTable') ?? null))) && $_smarty_tpl->getValue('DataTable')) {?>
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/datatable/cdn.datatables.net/1.13.7/js/jquery.dataTables.js"), $_smarty_tpl);?>

        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/datatable/cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"), $_smarty_tpl);?>

        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/datatable/cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"), $_smarty_tpl);?>

        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/datatable/cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"), $_smarty_tpl);?>

        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/datatable/cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"), $_smarty_tpl);?>

        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/datatable/cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"), $_smarty_tpl);?>

        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/datatable/cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"), $_smarty_tpl);?>

        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/datatable/cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"), $_smarty_tpl);?>

        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/datatable/cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"), $_smarty_tpl);?>

        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/datatable/cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"), $_smarty_tpl);?>

        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/datatable/cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"), $_smarty_tpl);?>

    <?php }?>
    <?php if ((true && ($_smarty_tpl->hasVariable('DatePicker') && null !== ($_smarty_tpl->getValue('DatePicker') ?? null))) && $_smarty_tpl->getValue('DatePicker')) {?>
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/flatpickr/cdn.jsdelivr.net/4.6.13/dist/flatpickr.min.js"), $_smarty_tpl);?>

    <?php }
} else { ?>
    <?php echo '<script'; ?>
 type="text/javascript" src="https://cdn.jsdelivr.net/lodash/4.16.3/lodash.min.js"><?php echo '</script'; ?>
>
    <?php echo '<script'; ?>
 type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.13.0/moment.min.js"><?php echo '</script'; ?>
>
    <?php echo '<script'; ?>
 type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery.form/3.50/jquery.form.min.js">
    <?php echo '</script'; ?>
>
    <?php if ((true && ($_smarty_tpl->hasVariable('Qtip') && null !== ($_smarty_tpl->getValue('Qtip') ?? null))) && $_smarty_tpl->getValue('Qtip')) {?>
        <?php echo '<script'; ?>
 type="text/javascript" src="https://cdn.jsdelivr.net/qtip2/3.0.3/jquery.qtip.min.js"><?php echo '</script'; ?>
>
    <?php }?>
    <?php if ((true && ($_smarty_tpl->hasVariable('Validator') && null !== ($_smarty_tpl->getValue('Validator') ?? null))) && $_smarty_tpl->getValue('Validator')) {?>
        <?php echo '<script'; ?>
 type="text/javascript"
            src="https://cdnjs.cloudflare.com/ajax/libs/jquery.bootstrapvalidator/0.5.3/js/bootstrapValidator.min.js"><?php echo '</script'; ?>
>
    <?php }?>
    <?php if ((true && ($_smarty_tpl->hasVariable('Trumbowyg') && null !== ($_smarty_tpl->getValue('Trumbowyg') ?? null))) && $_smarty_tpl->getValue('Trumbowyg')) {?>
        <?php echo '<script'; ?>
 src="//rawcdn.githack.com/RickStrahl/jquery-resizable/0.35/dist/jquery-resizable.min.js"><?php echo '</script'; ?>
>
        <?php echo '<script'; ?>
 src="https://cdnjs.cloudflare.com/ajax/libs/dompurify/2.4.0/purify.min.js"><?php echo '</script'; ?>
>
        <?php echo '<script'; ?>
 src="https://cdnjs.cloudflare.com/ajax/libs/Trumbowyg/2.27.3/trumbowyg.min.js"><?php echo '</script'; ?>
>
        <?php echo '<script'; ?>
 src="https://cdnjs.cloudflare.com/ajax/libs/Trumbowyg/2.27.3/plugins/resizimg/trumbowyg.resizimg.min.js">
        <?php echo '</script'; ?>
>
    <?php }?>
    <?php if ((true && ($_smarty_tpl->hasVariable('DataTable') && null !== ($_smarty_tpl->getValue('DataTable') ?? null))) && $_smarty_tpl->getValue('DataTable')) {?>
        <?php echo '<script'; ?>
 src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.js"><?php echo '</script'; ?>
>
        <?php echo '<script'; ?>
 src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"><?php echo '</script'; ?>
>
        <?php echo '<script'; ?>
 src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"><?php echo '</script'; ?>
>
        <?php echo '<script'; ?>
 src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"><?php echo '</script'; ?>
>
        <?php echo '<script'; ?>
 src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"><?php echo '</script'; ?>
>
        <?php echo '<script'; ?>
 src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"><?php echo '</script'; ?>
>
        <?php echo '<script'; ?>
 src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"><?php echo '</script'; ?>
>
        <?php echo '<script'; ?>
 src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"><?php echo '</script'; ?>
>
        <?php echo '<script'; ?>
 src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"><?php echo '</script'; ?>
>
        <?php echo '<script'; ?>
 src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"><?php echo '</script'; ?>
>
        <?php echo '<script'; ?>
 src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.colVis.min.js"><?php echo '</script'; ?>
>
    <?php }?>
    <?php if ((true && ($_smarty_tpl->hasVariable('DatePicker') && null !== ($_smarty_tpl->getValue('DatePicker') ?? null))) && $_smarty_tpl->getValue('DatePicker')) {?>
        <?php echo '<script'; ?>
 src="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.js"><?php echo '</script'; ?>
>
    <?php }
}
if ((true && ($_smarty_tpl->hasVariable('InlineEdit') && null !== ($_smarty_tpl->getValue('InlineEdit') ?? null))) && $_smarty_tpl->getValue('InlineEdit')) {?>
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/x-editable/js/bootstrap-editable.js"), $_smarty_tpl);?>

    <?php echo '<script'; ?>
 type="text/javascript"
        src="https://cdnjs.cloudflare.com/ajax/libs/x-editable/1.5.1/inputs-ext/wysihtml5/wysihtml5.js"><?php echo '</script'; ?>
>
    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/wysihtml5/bootstrap3-wysihtml5.all.min.js"), $_smarty_tpl);?>

<?php }
if ((true && ($_smarty_tpl->hasVariable('Select2') && null !== ($_smarty_tpl->getValue('Select2') ?? null))) && $_smarty_tpl->getValue('Select2')) {?>
    <?php echo '<script'; ?>
 src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"><?php echo '</script'; ?>
>
<?php }
if ((true && ($_smarty_tpl->hasVariable('Timepicker') && null !== ($_smarty_tpl->getValue('Timepicker') ?? null))) && $_smarty_tpl->getValue('Timepicker')) {?>
    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/jquery.timePicker.min.js"), $_smarty_tpl);?>

    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/jquery-ui-timepicker-addon.js"), $_smarty_tpl);?>

<?php }
if ((true && ($_smarty_tpl->hasVariable('Fullcalendar') && null !== ($_smarty_tpl->getValue('Fullcalendar') ?? null))) && $_smarty_tpl->getValue('Fullcalendar')) {?>
    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/fullcalendar.js"), $_smarty_tpl);?>

    <?php if ($_smarty_tpl->getValue('HtmlLang') != 'en') {?>
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/fullcalendarLang/".((string)$_smarty_tpl->getValue('HtmlLang')).".js"), $_smarty_tpl);?>

    <?php }
}?>

<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"phpscheduleit.js"), $_smarty_tpl);
}
}
