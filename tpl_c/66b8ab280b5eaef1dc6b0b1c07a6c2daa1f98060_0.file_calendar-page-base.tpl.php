<?php
/* Smarty version 5.6.0, created on 2025-11-17 10:49:40
  from 'file:Calendar/calendar-page-base.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691aefb4cabef2_94619515',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '66b8ab280b5eaef1dc6b0b1c07a6c2daa1f98060' => 
    array (
      0 => 'Calendar/calendar-page-base.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:globalheader.tpl' => 1,
    'file:Calendar/calendar.filter.tpl' => 1,
    'file:javascript-includes.tpl' => 1,
    'file:globalfooter.tpl' => 1,
  ),
))) {
function content_691aefb4cabef2_94619515 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Calendar';
$_smarty_tpl->renderSubTemplate('file:globalheader.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('Select2'=>true,'Fullcalendar'=>true,'cssFiles'=>'scripts/css/jqtree.css,css/schedule.css','printCssFiles'=>'css/calendar.print.css'), (int) 0, $_smarty_current_dir);
?>

<div id="page-<?php echo $_smarty_tpl->getValue('pageIdSuffix');?>
">
    <?php $_smarty_tpl->renderSubTemplate('file:Calendar/calendar.filter.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

    <div id="subscriptionContainer">
        <?php $_smarty_tpl->renderSubTemplate("Calendar/".((string)$_smarty_tpl->getValue('subscriptionTpl')), $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('IsSubscriptionAllowed'=>$_smarty_tpl->getValue('IsSubscriptionAllowed'),'IsSubscriptionEnabled'=>$_smarty_tpl->getValue('IsSubscriptionEnabled'),'SubscriptionUrl'=>$_smarty_tpl->getValue('SubscriptionUrl')), (int) 0, $_smarty_current_dir);
?>
    </div>

    <div id="calendar" class="mt-4"></div>

    <div id="dayDialog" class="card shadow bg-secondary-subtle position-absolute d-none p-0" style="z-index: 2000;">
        <div class="card-body">
            <?php if (!(true && ($_smarty_tpl->hasVariable('HideCreate') && null !== ($_smarty_tpl->getValue('HideCreate') ?? null))) || !$_smarty_tpl->getValue('HideCreate')) {?>
                <a href=" #" id="dayDialogCreate" class="link-success me-2"><i
                        class="bi bi-check-lg me-1"></i><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'CreateReservation'), $_smarty_tpl);?>
</a>
            <?php }?>
            <a href="#" id="dayDialogView" class="link-secondary me-2"><i
                    class="bi bi-search me-1"></i><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ViewDay'), $_smarty_tpl);?>
</a>
            <a href="#" id="dayDialogCancel" class="link-danger"><i
                    class="bi bi-dash-circle me-1"></i><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Cancel'), $_smarty_tpl);?>
</a>
        </div>
    </div>

    <div class="modal fade" id="moveErrorDialog" tabindex="-1" role="dialog" aria-labelledby="errorModalLabel"
        aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="errorModalLabel"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ErrorMovingReservation'), $_smarty_tpl);?>
</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <ul id="moveErrorsList"></ul>
                    </div>
                </div>
                <div class="modal-footer">
                    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('ok_button')->handle(array('id'=>"moveErrorOk"), $_smarty_tpl);?>

                </div>
            </div>
        </div>
    </div>

    <form id="moveReservationForm">
        <input id="moveReferenceNumber" type="hidden" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'REFERENCE_NUMBER'), $_smarty_tpl);?>
 />
        <input id="moveStartDate" type="hidden" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'BEGIN_DATE'), $_smarty_tpl);?>
 />
        <input id="moveResourceId" type="hidden" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'RESOURCE_ID'), $_smarty_tpl);?>
 value="0" />
        <input id="moveSourceResourceId" type="hidden" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'ORIGINAL_RESOURCE_ID'), $_smarty_tpl);?>
 value="0" />
    </form>

    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('csrf_token')->handle(array(), $_smarty_tpl);?>


    <?php $_smarty_tpl->renderSubTemplate("file:javascript-includes.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('Select2'=>true,'Fullcalendar'=>true), (int) 0, $_smarty_current_dir);
?>
    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"reservationPopup.js"), $_smarty_tpl);?>

    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"calendar.js"), $_smarty_tpl);?>

    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"ajax-helpers.js"), $_smarty_tpl);?>

    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"autocomplete.js"), $_smarty_tpl);?>

    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/tree.jquery.js"), $_smarty_tpl);?>


    <?php echo '<script'; ?>
 type="text/javascript">
        $(document).ready(function() {

            var options = {
                view: '<?php echo strtr((string)$_smarty_tpl->getValue('CalendarType'), array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));?>
',
                defaultDate: moment('<?php echo $_smarty_tpl->getValue('DisplayDate')->Format('Y-m-d');?>
', 'YYYY-MM-DD'),
                todayText: '<?php ob_start();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Today'), $_smarty_tpl);
$_prefixVariable2 = ob_get_clean();
echo strtr((string)$_prefixVariable2, array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));?>
',
                dayText: '<?php ob_start();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Day'), $_smarty_tpl);
$_prefixVariable3 = ob_get_clean();
echo strtr((string)$_prefixVariable3, array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));?>
',
                monthText: '<?php ob_start();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Month'), $_smarty_tpl);
$_prefixVariable4 = ob_get_clean();
echo strtr((string)$_prefixVariable4, array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));?>
',
                weekText: '<?php ob_start();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Week'), $_smarty_tpl);
$_prefixVariable5 = ob_get_clean();
echo strtr((string)$_prefixVariable5, array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));?>
',
                dayClickUrl: '<?php echo $_smarty_tpl->getValue('pageUrl');?>
?ct=<?php echo CalendarTypes::Day;?>
&sid=<?php echo strtr((string)$_smarty_tpl->getValue('ScheduleId'), array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));?>
&rid=<?php echo strtr((string)$_smarty_tpl->getValue('ResourceId'), array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));?>
&gid=<?php if ((true && ($_smarty_tpl->hasVariable('GroupId') && null !== ($_smarty_tpl->getValue('GroupId') ?? null)))) {
echo strtr((string)$_smarty_tpl->getValue('GroupId'), array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));
}?>',
                dayClickUrlTemplate: '<?php echo $_smarty_tpl->getValue('pageUrl');?>
?ct=<?php echo CalendarTypes::Day;?>
&sid=[sid]&rid=[rid]&gid=[gid]',
                dayNames: <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('js_array')->handle(array('array'=>$_smarty_tpl->getValue('DayNames')), $_smarty_tpl);?>
,
                dayNamesShort: <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('js_array')->handle(array('array'=>$_smarty_tpl->getValue('DayNamesShort')), $_smarty_tpl);?>
,
                monthNames: <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('js_array')->handle(array('array'=>$_smarty_tpl->getValue('MonthNames')), $_smarty_tpl);?>
,
                monthNamesShort: <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('js_array')->handle(array('array'=>$_smarty_tpl->getValue('MonthNamesShort')), $_smarty_tpl);?>
,
                timeFormat: '<?php echo $_smarty_tpl->getValue('TimeFormat');?>
',
                dayMonth: '<?php echo $_smarty_tpl->getValue('DateFormat');?>
',
                firstDay: <?php echo $_smarty_tpl->getValue('FirstDay');?>
,
                reservationUrl: '<?php echo $_smarty_tpl->getValue('CreateReservationPage');?>
?sid=<?php echo strtr((string)$_smarty_tpl->getValue('ScheduleId'), array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));?>
&rid=<?php echo strtr((string)$_smarty_tpl->getValue('ResourceId'), array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));?>
',
                reservationUrlTemplate: '<?php echo $_smarty_tpl->getValue('CreateReservationPage');?>
?sid=[sid]&rid=[rid]',
                reservable: true,
                eventsUrl: '<?php echo $_smarty_tpl->getValue('pageUrl');?>
',
                eventsData: {
                    dr: 'events',
                    sid: '<?php echo strtr((string)$_smarty_tpl->getValue('ScheduleId'), array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));?>
',
                    rid: '<?php echo strtr((string)$_smarty_tpl->getValue('ResourceId'), array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));?>
',
                    gid: '<?php if ((true && ($_smarty_tpl->hasVariable('GroupId') && null !== ($_smarty_tpl->getValue('GroupId') ?? null)))) {
echo strtr((string)$_smarty_tpl->getValue('GroupId'), array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));
}?>'
                },
                getSubscriptionUrl: '<?php echo $_smarty_tpl->getValue('pageUrl');?>
?dr=subscription',
                subscriptionEnableUrl: '<?php echo $_smarty_tpl->getValue('pageUrl');?>
?<?php echo QueryStringKeys::ACTION;?>
=<?php echo CalendarActions::ActionEnableSubscription;?>
',
                subscriptionDisableUrl: '<?php echo $_smarty_tpl->getValue('pageUrl');?>
?<?php echo QueryStringKeys::ACTION;?>
=<?php echo CalendarActions::ActionDisableSubscription;?>
',
                moveReservationUrl: "<?php echo $_smarty_tpl->getValue('Path');?>
ajax/reservation_move.php",
                returnTo: '<?php echo $_smarty_tpl->getValue('pageUrl');?>
',
                autocompleteUrl: "<?php echo $_smarty_tpl->getValue('Path');?>
ajax/autocomplete.php?type=<?php echo AutoCompleteType::User;?>
",
                showWeekNumbers: <?php if ($_smarty_tpl->getValue('ShowWeekNumbers')) {?>true<?php } else { ?>false<?php }?>
            };

            var calendar = new Calendar(options);
            calendar.init();

            calendar.bindResourceGroups(<?php echo $_smarty_tpl->getValue('ResourceGroupsAsJson');?>
, <?php echo (($tmp = $_smarty_tpl->getValue('SelectedGroupNode') ?? null)===null||$tmp==='' ? 0 ?? null : $tmp);?>
);

        });
    <?php echo '</script'; ?>
>
</div>
<?php $_smarty_tpl->renderSubTemplate('file:globalfooter.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
