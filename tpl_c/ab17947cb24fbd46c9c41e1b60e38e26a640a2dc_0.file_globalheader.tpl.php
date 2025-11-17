<?php
/* Smarty version 5.6.0, created on 2025-11-17 10:28:32
  from 'file:globalheader.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691aeac0712034_21946725',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'ab17947cb24fbd46c9c41e1b60e38e26a640a2dc' => 
    array (
      0 => 'globalheader.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_691aeac0712034_21946725 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl';
?><!DOCTYPE html>
<html lang="<?php echo $_smarty_tpl->getValue('HtmlLang');?>
" dir="<?php echo $_smarty_tpl->getValue('HtmlTextDirection');?>
">

<head>
    <title><?php if ((true && ($_smarty_tpl->hasVariable('TitleKey') && null !== ($_smarty_tpl->getValue('TitleKey') ?? null))) && $_smarty_tpl->getValue('TitleKey') != '') {
echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>$_smarty_tpl->getValue('TitleKey'),'args'=>$_smarty_tpl->getValue('TitleArgs')), $_smarty_tpl);
} else {
echo $_smarty_tpl->getValue('Title');
}?></title>
    <meta http-equiv="Content-Type" content="text/html; charset=<?php echo $_smarty_tpl->getValue('Charset');?>
" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex" />
    <?php if ((true && ($_smarty_tpl->hasVariable('ShouldLogout') && null !== ($_smarty_tpl->getValue('ShouldLogout') ?? null))) && $_smarty_tpl->getValue('ShouldLogout')) {?>
        <meta http-equiv="REFRESH"
            content="<?php echo $_smarty_tpl->getValue('SessionTimeoutSeconds');?>
;URL=<?php echo $_smarty_tpl->getValue('Path');?>
logout.php?<?php echo QueryStringKeys::REDIRECT;?>
=<?php echo $_smarty_tpl->getSmarty()->getModifierCallback('urlencode')($_SERVER['REQUEST_URI']);?>
" />
    <?php }?>
    <link rel="shortcut icon" href="<?php echo $_smarty_tpl->getValue('Path');
echo $_smarty_tpl->getValue('FaviconUrl');?>
" />
    <link rel="icon" href="<?php echo $_smarty_tpl->getValue('Path');
echo $_smarty_tpl->getValue('FaviconUrl');?>
" />
    <!-- JavaScript -->
    <?php if ((true && ($_smarty_tpl->hasVariable('UseLocalJquery') && null !== ($_smarty_tpl->getValue('UseLocalJquery') ?? null))) && $_smarty_tpl->getValue('UseLocalJquery')) {?>
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/jquery-3.3.1.min.js"), $_smarty_tpl);?>

        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/jquery-migrate-3.0.1.min.js"), $_smarty_tpl);?>

        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/jquery-ui.1.12.1.custom.min.js"), $_smarty_tpl);?>

        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"bootstrap/js/bootstrap.bundle.min.js"), $_smarty_tpl);?>

    <?php } else { ?>
        <?php echo '<script'; ?>
 src="https://code.jquery.com/jquery-3.3.1.min.js"
            integrity="sha256-FgpCb/KJQlLNfOu91ta32o/NMZxltwRo8QtmkMRdAu8=" crossorigin="anonymous"><?php echo '</script'; ?>
>
        <?php echo '<script'; ?>
 src="https://code.jquery.com/jquery-migrate-3.0.1.min.js"><?php echo '</script'; ?>
>
        <?php echo '<script'; ?>
 src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"
            integrity="sha256-VazP97ZCwtekAsvgPBSUwPFKdrwD3unUfSGVYrahUqU=" crossorigin="anonymous"><?php echo '</script'; ?>
>
        <?php echo '<script'; ?>
 src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous">
        <?php echo '</script'; ?>
>
    <?php }?>

    <!-- End JavaScript -->

    <!-- CSS -->
    <?php if ((true && ($_smarty_tpl->hasVariable('UseLocalJquery') && null !== ($_smarty_tpl->getValue('UseLocalJquery') ?? null))) && $_smarty_tpl->getValue('UseLocalJquery')) {?>
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('cssfile')->handle(array('src'=>"scripts/css/smoothness/jquery-ui.1.12.1.custom.min.css"), $_smarty_tpl);?>

        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('cssfile')->handle(array('src'=>"css/bootstrap-icons/css/bootstrap-icons.min.css",'rel'=>"stylesheet"), $_smarty_tpl);?>

        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('cssfile')->handle(array('src'=>"scripts/bootstrap/css/bootstrap.css",'rel'=>"stylesheet"), $_smarty_tpl);?>

        <?php if ((true && ($_smarty_tpl->hasVariable('Qtip') && null !== ($_smarty_tpl->getValue('Qtip') ?? null))) && $_smarty_tpl->getValue('Qtip')) {?>
            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('cssfile')->handle(array('src'=>"css/jquery.qtip.min.css",'rel'=>"stylesheet"), $_smarty_tpl);?>

        <?php }?>
        <?php if ((true && ($_smarty_tpl->hasVariable('Validator') && null !== ($_smarty_tpl->getValue('Validator') ?? null))) && $_smarty_tpl->getValue('Validator')) {?>
            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('cssfile')->handle(array('src'=>"css/bootstrapValidator.min.css",'rel'=>"stylesheet"), $_smarty_tpl);?>

        <?php }?>
        <?php if ((true && ($_smarty_tpl->hasVariable('Trumbowyg') && null !== ($_smarty_tpl->getValue('Trumbowyg') ?? null))) && $_smarty_tpl->getValue('Trumbowyg')) {?>
            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('cssfile')->handle(array('src'=>"css/trumbowyg.min.css",'rel'=>"stylesheet"), $_smarty_tpl);?>

        <?php }?>
        <?php if ((true && ($_smarty_tpl->hasVariable('DataTable') && null !== ($_smarty_tpl->getValue('DataTable') ?? null))) && $_smarty_tpl->getValue('DataTable')) {?>
            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('cssfile')->handle(array('src'=>"scripts/css/datatable/cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css",'rel'=>"stylesheet"), $_smarty_tpl);?>

            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('cssfile')->handle(array('src'=>"scripts/css/datatable/cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css",'rel'=>"stylesheet"), $_smarty_tpl);?>

            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('cssfile')->handle(array('src'=>"scripts/css/datatable/cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css",'rel'=>"stylesheet"), $_smarty_tpl);?>

        <?php }?>
        <?php if ((true && ($_smarty_tpl->hasVariable('DatePicker') && null !== ($_smarty_tpl->getValue('DatePicker') ?? null))) && $_smarty_tpl->getValue('DatePicker')) {?>
            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('cssfile')->handle(array('src'=>"scripts/css/flatpickr/cdn.jsdelivr.net/npm/flatpickr/4.6.13/dist/flatpickr.min.css",'rel'=>"stylesheet"), $_smarty_tpl);?>

        <?php }?>
    <?php } else { ?>
        <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/smoothness/jquery-ui.css" type="text/css" />
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
            integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

        <link rel="stylesheet" href="https://cdn.jsdelivr.net/qtip2/3.0.3/jquery.qtip.min.css" type="text/css" />
        <?php if ((true && ($_smarty_tpl->hasVariable('Validator') && null !== ($_smarty_tpl->getValue('Validator') ?? null))) && $_smarty_tpl->getValue('Validator')) {?>
            <link rel="stylesheet"
                href="https://cdnjs.cloudflare.com/ajax/libs/jquery.bootstrapvalidator/0.5.3/css/bootstrapValidator.min.css"
                type="text/css" />
        <?php }?>
        <?php if ((true && ($_smarty_tpl->hasVariable('Trumbowyg') && null !== ($_smarty_tpl->getValue('Trumbowyg') ?? null))) && $_smarty_tpl->getValue('Trumbowyg')) {?>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/Trumbowyg/2.27.3/ui/trumbowyg.min.css"
                type="text/css" />
        <?php }?>
        <?php if ((true && ($_smarty_tpl->hasVariable('DataTable') && null !== ($_smarty_tpl->getValue('DataTable') ?? null))) && $_smarty_tpl->getValue('DataTable')) {?>
            <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css" type="text/css" />
            <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
            <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css"
                type="text/css">
        <?php }?>
        <?php if ((true && ($_smarty_tpl->hasVariable('DatePicker') && null !== ($_smarty_tpl->getValue('DatePicker') ?? null))) && $_smarty_tpl->getValue('DatePicker')) {?>
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr@4.6.13/dist/flatpickr.min.css">
        <?php }?>
    <?php }?>
    <?php if ((true && ($_smarty_tpl->hasVariable('InlineEdit') && null !== ($_smarty_tpl->getValue('InlineEdit') ?? null))) && $_smarty_tpl->getValue('InlineEdit')) {?>
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('cssfile')->handle(array('src'=>"scripts/js/x-editable/css/bootstrap-editable.css",'rel'=>"stylesheet"), $_smarty_tpl);?>

        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('cssfile')->handle(array('src'=>"scripts/js/wysihtml5/bootstrap3-wysihtml5.min.css",'rel'=>"stylesheet"), $_smarty_tpl);?>

    <?php }?>
    <?php if ((true && ($_smarty_tpl->hasVariable('Select2') && null !== ($_smarty_tpl->getValue('Select2') ?? null))) && $_smarty_tpl->getValue('Select2')) {?>
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <?php }?>
    <?php if ((true && ($_smarty_tpl->hasVariable('Timepicker') && null !== ($_smarty_tpl->getValue('Timepicker') ?? null))) && $_smarty_tpl->getValue('Timepicker')) {?>
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('cssfile')->handle(array('src'=>"scripts/css/timePicker.css",'rel'=>"stylesheet"), $_smarty_tpl);?>

    <?php }?>
    <?php if ((true && ($_smarty_tpl->hasVariable('Fullcalendar') && null !== ($_smarty_tpl->getValue('Fullcalendar') ?? null))) && $_smarty_tpl->getValue('Fullcalendar')) {?>
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('cssfile')->handle(array('src'=>"scripts/css/fullcalendar.min.css"), $_smarty_tpl);?>

        <link rel='stylesheet' type='text/css' href='<?php echo $_smarty_tpl->getValue('Path');?>
scripts/css/fullcalendar.print.css' media='print' />
    <?php }?>

    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/jquery-ui-timepicker-addon.js"), $_smarty_tpl);?>

    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('cssfile')->handle(array('src'=>"scripts/css/jquery-ui-timepicker-addon.css"), $_smarty_tpl);?>

    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('cssfile')->handle(array('src'=>"librebooking.css"), $_smarty_tpl);?>

    <?php if ((true && ($_smarty_tpl->hasVariable('cssFiles') && null !== ($_smarty_tpl->getValue('cssFiles') ?? null))) && $_smarty_tpl->getValue('cssFiles') != '') {?>
        <?php $_smarty_tpl->assign('CssFileList', $_smarty_tpl->getSmarty()->getModifierCallback('split')($_smarty_tpl->getValue('cssFiles'),','), false, NULL);?>
        <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('CssFileList'), 'cssFile');
$foreach1DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('cssFile')->value) {
$foreach1DoElse = false;
?>
            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('cssfile')->handle(array('src'=>$_smarty_tpl->getValue('cssFile')), $_smarty_tpl);?>

        <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
    <?php }?>
    <?php if ((true && ($_smarty_tpl->hasVariable('CssUrl') && null !== ($_smarty_tpl->getValue('CssUrl') ?? null))) && $_smarty_tpl->getValue('CssUrl') != '') {?>
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('cssfile')->handle(array('src'=>$_smarty_tpl->getValue('CssUrl')), $_smarty_tpl);?>

    <?php }?>
    <?php if ((true && ($_smarty_tpl->hasVariable('CssStylingFile') && null !== ($_smarty_tpl->getValue('CssStylingFile') ?? null))) && $_smarty_tpl->getValue('CssStylingFile') != '') {?>
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('cssfile')->handle(array('src'=>'styling-plugin.php'), $_smarty_tpl);?>

    <?php }?>
    <?php if ((true && ($_smarty_tpl->hasVariable('CssExtensionFile') && null !== ($_smarty_tpl->getValue('CssExtensionFile') ?? null))) && $_smarty_tpl->getValue('CssExtensionFile') != '') {?>
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('cssfile')->handle(array('src'=>$_smarty_tpl->getValue('CssExtensionFile')), $_smarty_tpl);?>

    <?php }?>

    <?php if ((true && ($_smarty_tpl->hasVariable('printCssFiles') && null !== ($_smarty_tpl->getValue('printCssFiles') ?? null))) && $_smarty_tpl->getValue('printCssFiles') != '') {?>
        <?php $_smarty_tpl->assign('PrintCssFileList', $_smarty_tpl->getSmarty()->getModifierCallback('split')($_smarty_tpl->getValue('printCssFiles'),','), false, NULL);?>
        <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('PrintCssFileList'), 'cssFile');
$foreach2DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('cssFile')->value) {
$foreach2DoElse = false;
?>
            <link rel='stylesheet' type='text/css' href='<?php echo $_smarty_tpl->getValue('Path');
echo $_smarty_tpl->getValue('cssFile');?>
' media='print' />
        <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
    <?php }?>

    <!-- End CSS -->
</head>

<body data-bs-theme='<?php echo $_smarty_tpl->getValue('cssTheme');?>
'>

    <?php if (!(true && ($_smarty_tpl->hasVariable('HideNavBar') && null !== ($_smarty_tpl->getValue('HideNavBar') ?? null))) || $_smarty_tpl->getValue('HideNavBar') == false) {?>
        <div class="d-flex align-items-center gap-2 m-2">
            <a class="navbar-brand" href="<?php echo $_smarty_tpl->getValue('HomeUrl');?>
">
                <img src="<?php echo $_smarty_tpl->getValue('Path');?>
img/<?php echo $_smarty_tpl->getValue('LogoUrl');?>
?<?php echo $_smarty_tpl->getValue('Version');?>
" alt="<?php echo $_smarty_tpl->getValue('Title');?>
" class="logo">
            </a>
            <div class="border-start ps-2 d-flex flex-column">
                <?php if ($_smarty_tpl->getValue('CompanyName') != '') {?>
                    <h5 class="mb-0"><a class="link-primary" href="<?php echo $_smarty_tpl->getValue('CompanyUrl');?>
"><?php echo $_smarty_tpl->getValue('CompanyName');?>
</a></h5>
                <?php }?>
                <h5 class="mb-0"><a class="link-primary" href="<?php echo $_smarty_tpl->getValue('HomeUrl');?>
"><?php echo $_smarty_tpl->getValue('AppTitle');?>
</a></h5>
            </div>
        </div>
        <nav class="navbar navbar-expand-lg bg-light shadow-sm py-2 sticky-top">
            <div class="container-fluid">
                <button type="button" class="navbar-toggler" data-bs-toggle="collapse"
                    data-bs-target="#librebooking-navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="librebooking-navigation">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <?php if ((true && ($_smarty_tpl->hasVariable('LoggedIn') && null !== ($_smarty_tpl->getValue('LoggedIn') ?? null))) && $_smarty_tpl->getValue('LoggedIn')) {?>
                            <li class="nav-item" id="navDashboard"><a class="nav-link link-primary"
                                    href="<?php echo $_smarty_tpl->getValue('Path');
echo Pages::DASHBOARD;?>
"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Dashboard"), $_smarty_tpl);?>
</a></li>
                            <li class="nav-item dropdown" id="navMyAccountDropdown">
                                <a href="#" class="nav-link  link-primary dropdown-toggle" role="button"
                                    data-bs-toggle="dropdown"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"MyAccount"), $_smarty_tpl);?>
</a>
                                <ul class="dropdown-menu">
                                    <li id="navProfile"><a class="dropdown-item"
                                            href="<?php echo $_smarty_tpl->getValue('Path');
echo Pages::PROFILE;?>
"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Profile"), $_smarty_tpl);?>
</a></li>
                                    <li id="navPassword"><a class="dropdown-item"
                                            href="<?php echo $_smarty_tpl->getValue('Path');
echo Pages::PASSWORD;?>
"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"ChangePassword"), $_smarty_tpl);?>
</a></li>
                                    <li id="navNotification">
                                        <a class="dropdown-item"
                                            href="<?php echo $_smarty_tpl->getValue('Path');
echo Pages::NOTIFICATION_PREFERENCES;?>
"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"NotificationPreferences"), $_smarty_tpl);?>
</a>
                                    </li>
                                    <?php if ((true && ($_smarty_tpl->hasVariable('ShowParticipation') && null !== ($_smarty_tpl->getValue('ShowParticipation') ?? null))) && $_smarty_tpl->getValue('ShowParticipation')) {?>
                                        <li id="navInvitations">
                                            <a class="dropdown-item"
                                                href="<?php echo $_smarty_tpl->getValue('Path');
echo Pages::PARTICIPATION;?>
"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"OpenInvitations"), $_smarty_tpl);?>
</a>
                                        </li>
                                    <?php }?>
                                    <?php if ((true && ($_smarty_tpl->hasVariable('CreditsEnabled') && null !== ($_smarty_tpl->getValue('CreditsEnabled') ?? null))) && $_smarty_tpl->getValue('CreditsEnabled')) {?>
                                        <li id="navUserCredits">
                                            <a class="dropdown-item" href="<?php echo $_smarty_tpl->getValue('Path');
echo Pages::CREDITS;?>
"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Credits"), $_smarty_tpl);?>
</a>
                                        </li>
                                    <?php }?>
                                </ul>
                            </li>
                            <li class="nav-item dropdown" id="navScheduleDropdown">
                                <a href="#" class="nav-link link-primary dropdown-toggle" role="button"
                                    data-bs-toggle="dropdown"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Schedule"), $_smarty_tpl);?>
</a>
                                <ul class="dropdown-menu">
                                    <li id="navBookings"><a class="dropdown-item"
                                            href="<?php echo $_smarty_tpl->getValue('Path');
echo Pages::SCHEDULE;?>
"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Bookings"), $_smarty_tpl);?>
</a>
                                    </li>
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li id="navMyCalendar"><a class="dropdown-item"
                                            href="<?php echo $_smarty_tpl->getValue('Path');
echo Pages::MY_CALENDAR;?>
"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"MyCalendar"), $_smarty_tpl);?>
</a></li>
                                    <li id="navResourceCalendar"><a class="dropdown-item"
                                            href="<?php echo $_smarty_tpl->getValue('Path');
echo Pages::CALENDAR;?>
"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"ResourceCalendar"), $_smarty_tpl);?>
</a></li>
                                    <!--<li class="menuitem"><a href="#"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Current Status"), $_smarty_tpl);?>
</a></li>-->
                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>
                                    <li id="navFindATime"><a class="dropdown-item"
                                            href="<?php echo $_smarty_tpl->getValue('Path');
echo Pages::OPENINGS;?>
"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"FindATime"), $_smarty_tpl);?>
</a>
                                    </li>
                                    <li id="navFindATime"><a class="dropdown-item"
                                            href="<?php echo $_smarty_tpl->getValue('Path');
echo Pages::SEARCH_RESERVATIONS;?>
"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"SearchReservations"), $_smarty_tpl);?>
</a>
                                    </li>
                                </ul>
                            </li>
                            <li class="nav-item dropdown" id="navReportsDropdown">
                                <a href="#" class="nav-link link-primary dropdown-toggle" role="button"
                                    data-bs-toggle="dropdown"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Check"), $_smarty_tpl);?>
</a>
                                <ul class="dropdown-menu">
                                    <li id="CheckResources"><a class="dropdown-item"
                                            href="<?php echo $_smarty_tpl->getValue('Path');?>
view_resources.php"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Resources'), $_smarty_tpl);?>
</a>
                                    </li>
                                    <li id="CheckSchedules"><a class="dropdown-item"
                                            href="<?php echo $_smarty_tpl->getValue('Path');?>
view_schedules.php"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Schedules'), $_smarty_tpl);?>
</a>
                                    </li>
                                </ul>
                            </li>
                            <?php if ((true && ($_smarty_tpl->hasVariable('CanViewAdmin') && null !== ($_smarty_tpl->getValue('CanViewAdmin') ?? null))) && $_smarty_tpl->getValue('CanViewAdmin')) {?>
                                <li class="nav-item dropdown" id="navApplicationManagementDropdown">
                                    <a href="#" class="nav-link link-primary dropdown-toggle" role="button"
                                        data-bs-toggle="dropdown"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"ApplicationManagement"), $_smarty_tpl);?>
</a>
                                    <ul class="dropdown-menu">
                                        <li id="navManageReservations"><a class="dropdown-item"
                                                href="<?php echo $_smarty_tpl->getValue('Path');?>
admin/manage_reservations.php"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"ManageReservations"), $_smarty_tpl);?>
</a>
                                        </li>
                                        <li id="navManageBlackouts"><a class="dropdown-item"
                                                href="<?php echo $_smarty_tpl->getValue('Path');?>
admin/manage_blackouts.php"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"ManageBlackouts"), $_smarty_tpl);?>
</a>
                                        </li>
                                        <li id="navManageQuotas"><a class="dropdown-item"
                                                href="<?php echo $_smarty_tpl->getValue('Path');?>
admin/manage_quotas.php"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"ManageQuotas"), $_smarty_tpl);?>
</a>
                                        </li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li id="navManageSchedules"><a class="dropdown-item"
                                                href="<?php echo $_smarty_tpl->getValue('Path');?>
admin/manage_schedules.php"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"ManageSchedules"), $_smarty_tpl);?>
</a>
                                        <li id="navManageResources"><a class="dropdown-item"
                                                href="<?php echo $_smarty_tpl->getValue('Path');?>
admin/manage_resources.php"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"ManageResources"), $_smarty_tpl);?>
</a>
                                        </li>
                                        <li id="navManageAccessories"><a class="dropdown-item"
                                                href="<?php echo $_smarty_tpl->getValue('Path');?>
admin/manage_accessories.php"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"ManageAccessories"), $_smarty_tpl);?>
</a>
                                        </li>

                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li id="navManageUsers"><a class="dropdown-item"
                                                href="<?php echo $_smarty_tpl->getValue('Path');?>
admin/manage_users.php"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"ManageUsers"), $_smarty_tpl);?>
</a>
                                        </li>
                                        <li id="navManageGroups"><a class="dropdown-item"
                                                href="<?php echo $_smarty_tpl->getValue('Path');?>
admin/manage_groups.php"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"ManageGroups"), $_smarty_tpl);?>
</a>
                                        </li>

                                        <li id="navManageAnnouncements"><a class="dropdown-item"
                                                href="<?php echo $_smarty_tpl->getValue('Path');?>
admin/manage_announcements.php"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"ManageAnnouncements"), $_smarty_tpl);?>
</a>
                                        </li>
                                        <li class="divider"></li>
                                        <?php if ((true && ($_smarty_tpl->hasVariable('PaymentsEnabled') && null !== ($_smarty_tpl->getValue('PaymentsEnabled') ?? null))) && $_smarty_tpl->getValue('PaymentsEnabled')) {?>
                                            <li id="navManagePayments"><a class="dropdown-item"
                                                    href="<?php echo $_smarty_tpl->getValue('Path');?>
admin/manage_payments.php"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"ManagePayments"), $_smarty_tpl);?>
</a>
                                            </li>
                                        <?php }?>
                                        <li id="navManageAttributes"><a class="dropdown-item"
                                                href="<?php echo $_smarty_tpl->getValue('Path');?>
admin/manage_attributes.php"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"CustomAttributes"), $_smarty_tpl);?>
</a>
                                        </li>
                                    </ul>
                                </li>
                            <?php }?>
                            <?php if ((true && ($_smarty_tpl->hasVariable('CanViewResponsibilities') && null !== ($_smarty_tpl->getValue('CanViewResponsibilities') ?? null))) && $_smarty_tpl->getValue('CanViewResponsibilities')) {?>
                                <li class="nav-item dropdown" id="navResponsibilitiesDropdown">
                                    <a href="#" class="nav-link link-primary dropdown-toggle" role="button"
                                        data-bs-toggle="dropdown"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Responsibilities"), $_smarty_tpl);?>
</a>
                                    <ul class="dropdown-menu">
                                        <?php if ((true && ($_smarty_tpl->hasVariable('CanViewGroupAdmin') && null !== ($_smarty_tpl->getValue('CanViewGroupAdmin') ?? null))) && $_smarty_tpl->getValue('CanViewGroupAdmin')) {?>
                                            <li id="navResponsibilitiesGAUsers"><a class="dropdown-item"
                                                    href="<?php echo $_smarty_tpl->getValue('Path');?>
admin/manage_group_users.php"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"ManageUsers"), $_smarty_tpl);?>
</a>
                                            </li>
                                            <li id="navResponsibilitiesGAReservations"><a class="dropdown-item"
                                                    href="<?php echo $_smarty_tpl->getValue('Path');?>
admin/manage_group_reservations.php"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"GroupReservations"), $_smarty_tpl);?>
</a>
                                            </li>
                                            <li id="navResponsibilitiesGAGroups"><a class="dropdown-item"
                                                    href="<?php echo $_smarty_tpl->getValue('Path');?>
admin/manage_admin_groups.php"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"ManageGroups"), $_smarty_tpl);?>
</a>
                                            </li>
                                        <?php }?>
                                        <?php if (((true && ($_smarty_tpl->hasVariable('CanViewResourceAdmin') && null !== ($_smarty_tpl->getValue('CanViewResourceAdmin') ?? null))) && $_smarty_tpl->getValue('CanViewResourceAdmin')) || ((true && ($_smarty_tpl->hasVariable('CanViewScheduleAdmin') && null !== ($_smarty_tpl->getValue('CanViewScheduleAdmin') ?? null))) && $_smarty_tpl->getValue('CanViewScheduleAdmin'))) {?>
                                            <li id="navResponsibilitiesRAResources"><a class="dropdown-item"
                                                    href="<?php echo $_smarty_tpl->getValue('Path');?>
admin/manage_admin_resources.php"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"ManageResources"), $_smarty_tpl);?>
</a>
                                            </li>
                                            <li id="navResponsibilitiesRABlackouts"><a class="dropdown-item"
                                                    href="<?php echo $_smarty_tpl->getValue('Path');?>
admin/manage_blackouts.php"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"ManageBlackouts"), $_smarty_tpl);?>
</a>
                                            </li>
                                        <?php }?>
                                        <?php if ((true && ($_smarty_tpl->hasVariable('CanViewResourceAdmin') && null !== ($_smarty_tpl->getValue('CanViewResourceAdmin') ?? null))) && $_smarty_tpl->getValue('CanViewResourceAdmin')) {?>
                                            <li id="navResponsibilitiesRAReservations">
                                                <a class="dropdown-item"
                                                    href="<?php echo $_smarty_tpl->getValue('Path');?>
admin/manage_resource_reservations.php"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"ResourceReservations"), $_smarty_tpl);?>
</a>
                                            </li>
                                        <?php }?>
                                        <?php if ((true && ($_smarty_tpl->hasVariable('CanViewScheduleAdmin') && null !== ($_smarty_tpl->getValue('CanViewScheduleAdmin') ?? null))) && $_smarty_tpl->getValue('CanViewScheduleAdmin')) {?>
                                            <li id="navResponsibilitiesSASchedules">
                                                <a class="dropdown-item"
                                                    href="<?php echo $_smarty_tpl->getValue('Path');?>
admin/manage_admin_schedules.php"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"ManageSchedules"), $_smarty_tpl);?>
</a>
                                            </li>
                                            <li id="navResponsibilitiesSAReservations">
                                                <a class="dropdown-item"
                                                    href="<?php echo $_smarty_tpl->getValue('Path');?>
admin/manage_schedule_reservations.php"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"ScheduleReservations"), $_smarty_tpl);?>
</a>
                                            </li>
                                        <?php }?>
                                        <li id="navResponsibilitiesAnnouncements">
                                            <a class="dropdown-item"
                                                href="<?php echo $_smarty_tpl->getValue('Path');?>
admin/manage_announcements.php"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"ManageAnnouncements"), $_smarty_tpl);?>
</a>
                                        </li>
                                    </ul>
                                </li>
                            <?php }?>
                            <?php if ((true && ($_smarty_tpl->hasVariable('CanViewReports') && null !== ($_smarty_tpl->getValue('CanViewReports') ?? null))) && $_smarty_tpl->getValue('CanViewReports')) {?>
                                <li class="nav-item dropdown" id="navReportsDropdown">
                                    <a href="#" class="nav-link link-primary dropdown-toggle" role="button"
                                        data-bs-toggle="dropdown"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Reports"), $_smarty_tpl);?>
</a>
                                    <ul class="dropdown-menu">
                                        <li id="navGenerateReport">
                                            <a class="dropdown-item"
                                                href="<?php echo $_smarty_tpl->getValue('Path');?>
reports/<?php echo Pages::REPORTS_GENERATE;?>
"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'GenerateReport'), $_smarty_tpl);?>
</a>
                                        </li>
                                        <li id="navSavedReports">
                                            <a class="dropdown-item"
                                                href="<?php echo $_smarty_tpl->getValue('Path');?>
reports/<?php echo Pages::REPORTS_SAVED;?>
"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'MySavedReports'), $_smarty_tpl);?>
</a>
                                        </li>
                                        <li id="navCommonReports">
                                            <a class="dropdown-item"
                                                href="<?php echo $_smarty_tpl->getValue('Path');?>
reports/<?php echo Pages::REPORTS_COMMON;?>
"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'CommonReports'), $_smarty_tpl);?>
</a>
                                        </li>
                                    </ul>
                                </li>
                            <?php }?>
                        <?php }?>

                    </ul>
                    <ul class="navbar-nav navbar-right">
                        <?php if ((true && ($_smarty_tpl->hasVariable('ShowScheduleLink') && null !== ($_smarty_tpl->getValue('ShowScheduleLink') ?? null))) && $_smarty_tpl->getValue('ShowScheduleLink')) {?>
                            <li class="nav-item dropdown" id="navScheduleDropdown">
                                <a href="#" class="nav-link link-primary dropdown-toggle" role="button"
                                    data-bs-toggle="dropdown"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Schedule"), $_smarty_tpl);?>
</a>
                                <ul class="dropdown-menu">
                                    <li id="navViewSchedule"><a class="dropdown-item"
                                            href="view-schedule.php"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ViewSchedule'), $_smarty_tpl);?>
</a>
                                    </li>
                                    <li id="navViewCalendar"><a class="dropdown-item"
                                            href="view-calendar.php"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ViewCalendar'), $_smarty_tpl);?>
</a>
                                    </li>
                                </ul>
                            </li>
                        <?php }?>
                        <?php if ((true && ($_smarty_tpl->hasVariable('CanViewAdmin') && null !== ($_smarty_tpl->getValue('CanViewAdmin') ?? null))) && $_smarty_tpl->getValue('CanViewAdmin')) {?>
                            <li class="nav-item dropdown" id="navHelpDropdown">
                                <a href="#" class="nav-link link-primary dropdown-toggle" role="button"
                                    data-bs-toggle="dropdown">
                                    <span class="visually-hidden">Configuration</span>
                                    <i class="bi bi-gear-fill"></i>
                                    <?php if ((true && ($_smarty_tpl->hasVariable('ShowNewVersion') && null !== ($_smarty_tpl->getValue('ShowNewVersion') ?? null))) && $_smarty_tpl->getValue('ShowNewVersion')) {?><span
                                            class="badge badge-new-version new-version"
                                        id="newVersionBadge"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'NewVersion'), $_smarty_tpl);?>
</span><?php }?>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <?php if ((true && ($_smarty_tpl->hasVariable('EnableConfigurationPage') && null !== ($_smarty_tpl->getValue('EnableConfigurationPage') ?? null))) && $_smarty_tpl->getValue('EnableConfigurationPage')) {?>
                                        <li id="navManageConfiguration"><a class="dropdown-item"
                                                href="<?php echo $_smarty_tpl->getValue('Path');?>
admin/manage_configuration.php"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"ManageConfiguration"), $_smarty_tpl);?>
</a>
                                        </li>
                                    <?php }?>
                                    <li id="navEmailTemplates"><a class="dropdown-item"
                                            href="<?php echo $_smarty_tpl->getValue('Path');?>
admin/manage_email_templates.php"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"ManageEmailTemplates"), $_smarty_tpl);?>
</a>
                                    </li>
                                    <li id="navLookAndFeel"><a class="dropdown-item"
                                            href="<?php echo $_smarty_tpl->getValue('Path');?>
admin/manage_theme.php"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"LookAndFeel"), $_smarty_tpl);?>
</a>
                                    </li>
                                    <li id="navImport"><a class="dropdown-item"
                                            href="<?php echo $_smarty_tpl->getValue('Path');?>
admin/ics_import.php"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Import"), $_smarty_tpl);?>
</a>
                                    </li>
                                    <li id="navServerSettings"><a class="dropdown-item"
                                            href="<?php echo $_smarty_tpl->getValue('Path');?>
admin/server_settings.php"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"ServerSettings"), $_smarty_tpl);?>
</a>
                                    </li>
                                    <li id="navDataCleanup"><a class="dropdown-item"
                                            href="<?php echo $_smarty_tpl->getValue('Path');?>
admin/data_cleanup.php"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"DataCleanup"), $_smarty_tpl);?>
</a>
                                    </li>
                                    <?php if ((true && ($_smarty_tpl->hasVariable('ShowNewVersion') && null !== ($_smarty_tpl->getValue('ShowNewVersion') ?? null))) && $_smarty_tpl->getValue('ShowNewVersion')) {?>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                        <li id="navNewVersion" class="new-version">
                                            <a class="dropdown-item"
                                                href="https://github.com/LibreBooking/app/releases"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'WhatsNew'), $_smarty_tpl);?>
</a>
                                        </li>
                                    <?php }?>
                                </ul>
                            </li>
                        <?php }?>
                        <li class="nav-item dropdown" id="navHelpDropdown">
                            <a href="#" class="nav-link link-primary dropdown-toggle" role="button"
                                data-bs-toggle="dropdown"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Help"), $_smarty_tpl);?>
</a>
                            <ul class="dropdown-menu  dropdown-menu-end">
                                <li id="navHelp"><a class="dropdown-item"
                                        href="https://github.com/LibreBooking/app/wiki"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Help'), $_smarty_tpl);?>
</a>
                                </li>
                                <?php if ((true && ($_smarty_tpl->hasVariable('CanViewAdmin') && null !== ($_smarty_tpl->getValue('CanViewAdmin') ?? null))) && $_smarty_tpl->getValue('CanViewAdmin')) {?>
                                    <li id="navHelpAdmin"><a class="dropdown-item"
                                            href="https://github.com/LibreBooking/app/wiki/Administration"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Administration'), $_smarty_tpl);?>
</a>
                                    </li>
                                <?php }?>
                                <li id="navAbout"><a class="dropdown-item"
                                        href="<?php echo $_smarty_tpl->getValue('Path');?>
help.php?ht=about"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'About'), $_smarty_tpl);?>
</a></li>
                            </ul>
                        </li>
                        <?php if ((true && ($_smarty_tpl->hasVariable('LoggedIn') && null !== ($_smarty_tpl->getValue('LoggedIn') ?? null))) && $_smarty_tpl->getValue('LoggedIn')) {?>
                            <li class="nav-item" id="navSignOut"><a class="nav-link link-primary"
                                    href="<?php echo $_smarty_tpl->getValue('Path');?>
logout.php"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"SignOut"), $_smarty_tpl);?>
</a></li>
                        <?php } else { ?>
                            <li class="nav-item" id="navLogIn"><a class="nav-link  link-primary"
                                    href="<?php echo $_smarty_tpl->getValue('Path');?>
index.php"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"LogIn"), $_smarty_tpl);?>
</a></li>
                        <?php }?>
                    </ul>
                </div>
            </div>
        </nav>
    <?php }?>

<div id="main" class="container-fluid my-3"><?php }
}
