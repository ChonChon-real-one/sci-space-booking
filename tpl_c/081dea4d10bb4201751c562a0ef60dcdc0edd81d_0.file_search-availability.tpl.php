<?php
/* Smarty version 5.6.0, created on 2025-11-17 19:21:19
  from 'file:SearchAvailability/search-availability.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691b679f34f7a6_47622764',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '081dea4d10bb4201751c562a0ef60dcdc0edd81d' => 
    array (
      0 => 'SearchAvailability/search-availability.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:globalheader.tpl' => 1,
    'file:javascript-includes.tpl' => 1,
    'file:globalfooter.tpl' => 1,
  ),
))) {
function content_691b679f34f7a6_47622764 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\SearchAvailability';
$_smarty_tpl->renderSubTemplate('file:globalheader.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('Select2'=>true,'Timepicker'=>true), (int) 0, $_smarty_current_dir);
?>

<div class="page-search-availability">
    <div class="card shadow mb-3">
        <div class="card-body">
            <h1 class="text-center border-bottom mb-2"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"FindATime"), $_smarty_tpl);?>
</h1>
            <form role="form" name="searchForm" id="searchForm" method="post"
                action="<?php echo $_SERVER['SCRIPT_NAME'];?>
?action=search">
                <div class="row gy-2 mb-2">
                    <div class="form-group col-12 col-sm-2 d-flex align-items-center">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="anyResource" checked="checked" />
                            <label class="form-check-label" for="anyResource"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'AnyResource'), $_smarty_tpl);?>
</label>
                        </div>
                    </div>
                    <div class="form-group col-12 col-sm-10">
                        <label for="resourceGroups" class="visually-hidden"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Resources'), $_smarty_tpl);?>
</label>
                        <select id="resourceGroups" class="form-select form-select-sm" multiple="multiple"
                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'RESOURCE_ID','multi'=>true), $_smarty_tpl);?>
 disabled="disabled">
                            <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('Resources'), 'resource');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('resource')->value) {
$foreach0DoElse = false;
?>
                                <option value="<?php echo $_smarty_tpl->getValue('resource')->GetId();?>
"><?php echo $_smarty_tpl->getValue('resource')->GetName();?>
</option>
                            <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                        </select>
                    </div>

                    <div class="form-group col-6 col-sm-2">
                        <div class="input-group input-group-sm">
                            <input type="number" min="0" step="1" value="0" class="form-control hours-minutes"
                                id="hours" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'HOURS'), $_smarty_tpl);?>
 autofocus="autofocus" />
                            <label class="input-group-text hours-minutes"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Hours'), $_smarty_tpl);?>
</label>
                        </div>
                    </div>
                    <div class="form-group col-6 col-sm-2 me-1 me-md-5">
                        <div class="input-group input-group-sm">
                            <input type="number" min="0" step="5" value="30" class="form-control hours-minutes"
                                id="minutes" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'MINUTES'), $_smarty_tpl);?>
 />
                            <span class="input-group-text hours-minutes" for="minutes"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Minutes'), $_smarty_tpl);?>
</span>
                        </div>
                    </div>

                    <div class="form-group col-12 col-sm-7 d-flex align-items-center flex-wrap gap-2">
                        <div class="form-check d-inline-block me-2">
                            <input class="form-check-input" type="checkbox" id="specificTime"
                                <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'SPECIFIC_TIME'), $_smarty_tpl);?>
 />
                            <label class="form-check-label" for="specificTime"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'SpecificTime'), $_smarty_tpl);?>
</label>
                        </div>
                        <input <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'BEGIN_TIME'), $_smarty_tpl);?>
 type="text" id="startTime"
                            class="form-control form-control-sm dateinput d-inline-block timepicker"
                            value="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('format_date')->handle(array('format'=>'h:00 A','date'=>'now'), $_smarty_tpl);?>
" title="Start time" disabled="disabled" />
                        <span>-</span>
                        <input <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'END_TIME'), $_smarty_tpl);?>
 type="text" id="endTime"
                            class="form-control form-control-sm dateinput d-inline-block timepicker"
                            value="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('format_date')->handle(array('format'=>'h:00 A','date'=>Date::Now()->AddHours(1)), $_smarty_tpl);?>
" title="End time"
                            disabled="disabled" />

                    </div>
                </div>

                <div class="form-group d-flex flex-wrap mb-2">
                    <div class="btn-group-sm form-group" role="group" data-bs-toggle="buttons">
                        <input type="radio" id="today" class="btn-check" checked value="today"
                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'AVAILABILITY_RANGE'), $_smarty_tpl);?>
 />
                        <label class="btn btn-outline-primary" for="today">
                            <span class="d-none d-sm-inline-block"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Today'), $_smarty_tpl);?>
</span>
                            <span class="d-inline-block"> <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('format_date')->handle(array('date'=>$_smarty_tpl->getValue('Today'),'key'=>'calendar_dates'), $_smarty_tpl);?>
</span>
                        </label>

                        <input type="radio" id="tomorrow" class="btn-check" value="tomorrow"
                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'AVAILABILITY_RANGE'), $_smarty_tpl);?>
 />
                        <label class="btn btn-outline-primary" for="tomorrow">
                            <div class="d-none d-sm-inline-block"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Tomorrow'), $_smarty_tpl);?>
</div>
                            <div class="d-inline-block"> <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('format_date')->handle(array('date'=>$_smarty_tpl->getValue('Tomorrow'),'key'=>'calendar_dates'), $_smarty_tpl);?>
</div>
                        </label>

                        <input type="radio" id="thisweek" class="btn-check" value="thisweek"
                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'AVAILABILITY_RANGE'), $_smarty_tpl);?>
 />
                        <label class="btn btn-outline-primary" for="thisweek">
                            <div class="d-none d-sm-inline-block"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ThisWeek'), $_smarty_tpl);?>
</div>
                            <div class="d-inline-block d-sm-none"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Week'), $_smarty_tpl);?>
</div>
                        </label>

                        <input type="radio" id="daterange" class="btn-check" value="daterange"
                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'AVAILABILITY_RANGE'), $_smarty_tpl);?>
 />
                        <label class="btn btn-outline-primary" for="daterange">
                            <i class="bi bi-calendar3-range"></i>
                            <div class="d-none d-sm-inline-block"> <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'DateRange'), $_smarty_tpl);?>
</div>
                        </label>
                    </div>

                    <div class="d-flex flex-wrap">
                        <div class="form-group px-2">
                            <label for="beginDate" class="visually-hidden"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'BeginDate'), $_smarty_tpl);?>
</label>
                            <input type="date" id="beginDate" class="form-control form-control-sm dateinput"
                                placeholder="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'BeginDate'), $_smarty_tpl);?>
" disabled="disabled" />
                            <input type="hidden" id="formattedBeginDate" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'BEGIN_DATE'), $_smarty_tpl);?>
 />
                        </div>
                        <div class="form-group">
                            <label for="endDate" class="visually-hidden"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'EndDate'), $_smarty_tpl);?>
</label>
                            <input type="date" id="endDate" class="form-control form-control-sm dateinput"
                                placeholder="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'EndDate'), $_smarty_tpl);?>
" disabled="disabled" />
                            <input type="hidden" id="formattedEndDate" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'END_DATE'), $_smarty_tpl);?>
 />
                        </div>
                    </div>
                </div>

                <div class="form-group mb-2">
                    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('control')->handle(array('type'=>"RecurrenceControl"), $_smarty_tpl);?>

                </div>

                <div class="form-group mb-2">
                    <a class="link-primary" href="#" data-bs-toggle="collapse" data-bs-target="#advancedSearchOptions">
                        <i class="bi bi-plus-circle-fill"></i>
                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'MoreOptions'), $_smarty_tpl);?>

                    </a>
                </div>

                <div class="collapse row mb-2" id="advancedSearchOptions">
                    <div class="form-group col-6">
                        <label for="maxCapacity" class="hidden"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'MinimumCapacity'), $_smarty_tpl);?>
</label>
                        <input type='number' id='maxCapacity' min='0' size='5' maxlength='5'
                            class="form-control form-control-sm" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'MAX_PARTICIPANTS'), $_smarty_tpl);?>

                            value="<?php echo (($tmp = $_smarty_tpl->getValue('MaxParticipantsFilter') ?? null)===null||$tmp==='' ? '' ?? null : $tmp);?>
" placeholder="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'MinimumCapacity'), $_smarty_tpl);?>
" />

                    </div>
                    <div class="form-group col-6">
                        <label for="resourceType" class="hidden"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceType'), $_smarty_tpl);?>
</label>
                        <select id="resourceType" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'RESOURCE_TYPE_ID'), $_smarty_tpl);?>
 <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'RESOURCE_TYPE_ID'), $_smarty_tpl);?>

                            class="form-select form-select-sm">
                            <option value="">- <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceType'), $_smarty_tpl);?>
 -</option>
                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('object_html_options')->handle(array('options'=>$_smarty_tpl->getValue('ResourceTypes'),'label'=>'Name','key'=>'Id','selected'=>$_smarty_tpl->getValue('ResourceTypeIdFilter')), $_smarty_tpl);?>

                        </select>
                    </div>

                    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('ResourceAttributes'), 'attribute');
$foreach1DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('attribute')->value) {
$foreach1DoElse = false;
?>
                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('control')->handle(array('type'=>"AttributeControl",'attribute'=>$_smarty_tpl->getValue('attribute'),'align'=>'vertical','searchmode'=>true,'namePrefix'=>'r','class'=>"col-sm-6 col-12",'inputClass'=>"input-sm"), $_smarty_tpl);?>

                    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>

                    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('ResourceTypeAttributes'), 'attribute');
$foreach2DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('attribute')->value) {
$foreach2DoElse = false;
?>
                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('control')->handle(array('type'=>"AttributeControl",'attribute'=>$_smarty_tpl->getValue('attribute'),'align'=>'vertical','searchmode'=>true,'namePrefix'=>'rt','class'=>"col-sm-6 col-12",'inputClass'=>"input-sm"), $_smarty_tpl);?>

                    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                </div>

                <div class="form-group d-grid gy-2">
                    <button type="submit" class="btn btn-primary" value="submit" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'SUBMIT'), $_smarty_tpl);?>
>
                        <i class="bi bi-search me-1"></i><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'FindATime'), $_smarty_tpl);?>

                    </button>
                    <div class="text-center"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('indicator')->handle(array(), $_smarty_tpl);?>
</div>
                </div>
            </form>
        </div>
    </div>
    <div class="clearfix"></div>
    <div id="availability-results"></div>


    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('csrf_token')->handle(array(), $_smarty_tpl);?>


    <?php $_smarty_tpl->renderSubTemplate("file:javascript-includes.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('Select2'=>true,'Timepicker'=>true), (int) 0, $_smarty_current_dir);
?>
    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/tree.jquery.js"), $_smarty_tpl);?>

    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/jquery.cookie.js"), $_smarty_tpl);?>

    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"ajax-helpers.js"), $_smarty_tpl);?>

    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"availability-search.js"), $_smarty_tpl);?>

    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"resourcePopup.js"), $_smarty_tpl);?>

    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"date-helper.js"), $_smarty_tpl);?>

    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"recurrence.js"), $_smarty_tpl);?>


    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('control')->handle(array('type'=>"DatePickerSetupControl",'ControlId'=>"beginDate",'AltId'=>"formattedBeginDate",'DefaultDate'=>$_smarty_tpl->getValue('StartDate')), $_smarty_tpl);?>

    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('control')->handle(array('type'=>"DatePickerSetupControl",'ControlId'=>"endDate",'AltId'=>"formattedEndDate",'DefaultDate'=>$_smarty_tpl->getValue('StartDate')), $_smarty_tpl);?>

    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('control')->handle(array('type'=>"DatePickerSetupControl",'ControlId'=>"EndRepeat",'AltId'=>"formattedEndRepeat",'DefaultDate'=>$_smarty_tpl->getValue('StartDate')), $_smarty_tpl);?>

    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('control')->handle(array('type'=>"DatePickerSetupControl",'ControlId'=>"RepeatDate",'AltId'=>"formattedRepeatDate"), $_smarty_tpl);?>


    <?php echo '<script'; ?>
 type="text/javascript">
        $(document).ready(function() {

            var recurOpts = {
                repeatType: '',
                repeatInterval: '',
                repeatMonthlyType: '',
                repeatWeekdays: []
            };

            var recurrence = new Recurrence(recurOpts);
            recurrence.init();

            var opts = {
                reservationUrlTemplate: "<?php echo $_smarty_tpl->getValue('Path');
echo Pages::RESERVATION;?>
?<?php echo QueryStringKeys::RESOURCE_ID;?>
=[rid]&<?php echo QueryStringKeys::START_DATE;?>
=[sd]&<?php echo QueryStringKeys::END_DATE;?>
=[ed]"
            };
            var search = new AvailabilitySearch(opts);
            search.init();

            $('#resourceGroups').select2({
                placeholder: '<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Resources'), $_smarty_tpl);?>
'
            });

            $('.timepicker').timepicker({
                timeFormat: '<?php echo $_smarty_tpl->getValue('TimeFormat');?>
'
            });
        });
    <?php echo '</script'; ?>
>

</div>

<?php $_smarty_tpl->renderSubTemplate('file:globalfooter.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
