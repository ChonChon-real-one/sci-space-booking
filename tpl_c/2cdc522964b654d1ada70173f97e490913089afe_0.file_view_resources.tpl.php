<?php
/* Smarty version 5.6.0, created on 2025-11-17 15:30:18
  from 'file:../tpl/Admin/Resources/view_resources.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691b317a613463_50184382',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '2cdc522964b654d1ada70173f97e490913089afe' => 
    array (
      0 => '../tpl/Admin/Resources/view_resources.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:globalheader.tpl' => 1,
    'file:Admin/Resources/manage_resources_duration.tpl' => 1,
    'file:Admin/Resources/manage_resources_credits.tpl' => 1,
    'file:Admin/Resources/manage_resources_capacity.tpl' => 1,
    'file:Admin/Resources/manage_resources_access.tpl' => 1,
    'file:Admin/Resources/manage_resources_public.tpl' => 1,
    'file:Admin/InlineAttributeEdit.tpl' => 1,
    'file:javascript-includes.tpl' => 1,
    'file:globalfooter.tpl' => 1,
  ),
))) {
function content_691b317a613463_50184382 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Admin\\Resources';
$_smarty_tpl->renderSubTemplate('file:globalheader.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('DataTable'=>true), (int) 0, $_smarty_current_dir);
?>

<div id="page-manage-resources" class="admin-page">
    <div class="clearfix border-bottom mb-3">
        <h1 class="float-start"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ManageResources'), $_smarty_tpl);?>
</h1>
    </div>

    <div class="accordion">
        <div class="accordion-item shadow mb-3 panel-default filterTable" id="filter-resources-panel">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed link-primary fw-bold" type="button" data-bs-toggle="collapse"
                    data-bs-target="#filter-resources-content" aria-expanded="false"
                    aria-controls="filter-resources-content">
                    <i class="bi bi-funnel-fill me-1"></i><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Filter"), $_smarty_tpl);?>

                </button>
            </h2>
            <div id="filter-resources-content" class="accordion-collapse collapse">
                <form id="filterForm" class="horizontal-list" role="form" method="get">
                    <div class="accordion-body">
                        <div class="row gy-2 mb-2">
                            <?php $_smarty_tpl->assign('groupClass', "col-12 col-sm-4 col-md-3", false, NULL);?>

                            <div class="form-group <?php echo $_smarty_tpl->getValue('groupClass');?>
">
                                <label for="filterResourceName" class="fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Resource'), $_smarty_tpl);?>
</label>
                                <div class="position-relative">
                                    <input type="text" id="filterResourceName" class="form-control"
                                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'RESOURCE_NAME'), $_smarty_tpl);?>
 value="<?php echo $_smarty_tpl->getValue('ResourceNameFilter');?>
"
                                        placeholder="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Name'), $_smarty_tpl);?>
" />
                                    <span class="searchclear searchclear-label bi bi-x-circle-fill"
                                        ref="filterResourceName"></span>
                                </div>
                            </div>
                            <div class="form-group <?php echo $_smarty_tpl->getValue('groupClass');?>
">
                                <label for="filterScheduleId" class="fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Schedule'), $_smarty_tpl);?>
</label>
                                <select id="filterScheduleId" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'SCHEDULE_ID'), $_smarty_tpl);?>
 class="form-select">
                                    <option value=""><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'AllSchedules'), $_smarty_tpl);?>
</option>
                                    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('object_html_options')->handle(array('options'=>$_smarty_tpl->getValue('AllSchedules'),'key'=>'GetId','label'=>"GetName",'selected'=>$_smarty_tpl->getValue('ScheduleIdFilter')), $_smarty_tpl);?>

                                </select>
                            </div>

                            <div class="form-group <?php echo $_smarty_tpl->getValue('groupClass');?>
">
                                <label for="filterResourceType" class="fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceType'), $_smarty_tpl);?>
</label>
                                <select id="filterResourceType" class="form-select" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'RESOURCE_TYPE_ID'), $_smarty_tpl);?>
>
                                    <option value=""><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'AllResourceTypes'), $_smarty_tpl);?>
</option>
                                    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('object_html_options')->handle(array('options'=>$_smarty_tpl->getValue('ResourceTypes'),'key'=>'Id','label'=>"Name",'selected'=>$_smarty_tpl->getValue('ResourceTypeFilter')), $_smarty_tpl);?>

                                </select>
                            </div>
                            <div class="form-group <?php echo $_smarty_tpl->getValue('groupClass');?>
">
                                <label for="resourceStatusIdFilter"
                                    class="fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceStatus'), $_smarty_tpl);?>
</label>
                                <div class="d-flex flex-wrap">
                                    <select id="resourceStatusIdFilter" class="form-select inline w-auto"
                                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'RESOURCE_STATUS_ID'), $_smarty_tpl);?>
>
                                        <option value=""><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'AllResourceStatuses'), $_smarty_tpl);?>
</option>
                                        <option value="<?php echo ResourceStatus::AVAILABLE;?>
"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Available'), $_smarty_tpl);?>
</option>
                                        <option value="<?php echo ResourceStatus::UNAVAILABLE;?>
"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Unavailable'), $_smarty_tpl);?>

                                        </option>
                                        <option value="<?php echo ResourceStatus::HIDDEN;?>
"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Hidden'), $_smarty_tpl);?>
</option>
                                    </select>
                                    <label for="resourceReasonIdFilter"
                                        class="visually-hidden"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Reason'), $_smarty_tpl);?>
</label>
                                    <select id="resourceReasonIdFilter" class="form-select w-auto inline"
                                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'RESOURCE_STATUS_REASON_ID'), $_smarty_tpl);?>
>
                                        <option value="">-</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group <?php echo $_smarty_tpl->getValue('groupClass');?>
">
                                <label for="filterCapacity" class="fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'MinimumCapacity'), $_smarty_tpl);?>
</label>
                                <input type="number" min="0" id="filterCapacity" class="form-control"
                                    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'MAX_PARTICIPANTS'), $_smarty_tpl);?>
 value="<?php echo $_smarty_tpl->getValue('CapacityFilter');?>
"
                                    placeholder="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'MinimumCapacity'), $_smarty_tpl);?>
" />
                            </div>
                            <div class="form-group <?php echo $_smarty_tpl->getValue('groupClass');?>
">
                                <label for="filterRequiresApproval"
                                    class="fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceRequiresApproval'), $_smarty_tpl);?>
</label>
                                <select id="filterRequiresApproval" class="form-select" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'REQUIRES_APPROVAL'), $_smarty_tpl);?>

                                    title="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceRequiresApproval'), $_smarty_tpl);?>
">
                                    <option value=""><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceRequiresApproval'), $_smarty_tpl);?>
</option>
                                    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('html_options')->handle(array('options'=>$_smarty_tpl->getValue('YesNoOptions'),'selected'=>$_smarty_tpl->getValue('RequiresApprovalFilter')), $_smarty_tpl);?>

                                </select>
                            </div>
                            <div class="form-group <?php echo $_smarty_tpl->getValue('groupClass');?>
">
                                <label for="filterAutoAssign"
                                    class="fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourcePermissionAutoGranted'), $_smarty_tpl);?>
</label>
                                <select id="filterAutoAssign" class="form-select" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'AUTO_ASSIGN'), $_smarty_tpl);?>

                                    title="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourcePermissionAutoGranted'), $_smarty_tpl);?>
">
                                    <option value=""><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourcePermissionAutoGranted'), $_smarty_tpl);?>
</option>
                                    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('html_options')->handle(array('options'=>$_smarty_tpl->getValue('YesNoOptions'),'selected'=>$_smarty_tpl->getValue('AutoPermissionFilter')), $_smarty_tpl);?>

                                </select>
                            </div>
                            <div class="form-group <?php echo $_smarty_tpl->getValue('groupClass');?>
">
                                <label for="filterAllowMultiDay"
                                    class="fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceAllowMultiDay'), $_smarty_tpl);?>
</label>
                                <select id="filterAllowMultiDay" class="form-select" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'ALLOW_MULTIDAY'), $_smarty_tpl);?>

                                    title="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceAllowMultiDay'), $_smarty_tpl);?>
">
                                    <option value=""><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceAllowMultiDay'), $_smarty_tpl);?>
</option>
                                    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('html_options')->handle(array('options'=>$_smarty_tpl->getValue('YesNoOptions'),'selected'=>$_smarty_tpl->getValue('AllowMultiDayFilter')), $_smarty_tpl);?>

                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('AttributeFilters'), 'attribute');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('attribute')->value) {
$foreach0DoElse = false;
?>
                                <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('control')->handle(array('type'=>"AttributeControl",'idPrefix'=>"search",'attribute'=>$_smarty_tpl->getValue('attribute'),'searchmode'=>true,'class'=>"customAttribute filter-customAttribute".((string)$_smarty_tpl->getValue('attribute')->Id())."
                            ".((string)$_smarty_tpl->getValue('groupClass'))), $_smarty_tpl);?>

                            <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                        </div>

                        <div class="card-footer border-top pt-3">
                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('filter_button')->handle(array('id'=>"filter",'class'=>"btn-sm"), $_smarty_tpl);?>

                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('reset_button')->handle(array('id'=>"clearFilter",'class'=>"btn-sm"), $_smarty_tpl);?>

                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div id="globalError" class="error d-none"></div>

    <div class="card shadow panel-default admin-panel" id="list-resources-panel">
        <div class="card-body accordion" id="resourceList">
            <?php if (!( !$_smarty_tpl->hasVariable('Resources') || empty($_smarty_tpl->getValue('Resources')))) {?>
                <?php $_smarty_tpl->assign('tableId', 'resourcesTable', false, NULL);?>
                <table class="table table-borderless w-100" id="<?php echo $_smarty_tpl->getValue('tableId');?>
">
                    <thead class="d-none">
                        <tr>
                            <th><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Resources"), $_smarty_tpl);?>
</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('Resources'), 'resource');
$foreach1DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('resource')->value) {
$foreach1DoElse = false;
?>
                            <?php $_smarty_tpl->assign('id', $_smarty_tpl->getValue('resource')->GetResourceId(), false, NULL);?>
                            <tr>
                                <td>
                                    <div class="accordion-item shadow mb-2">
                                        <h2 class="accordion-header">
                                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#id<?php echo $_smarty_tpl->getValue('resource')->GetResourceId();?>
" aria-expanded="false"
                                                aria-controls="id<?php echo $_smarty_tpl->getValue('resource')->GetResourceId();?>
">
                                                <?php echo $_smarty_tpl->getValue('resource')->GetName();?>

                                            </button>
                                        </h2>
                                        <div id="id<?php echo $_smarty_tpl->getValue('id');?>
" class="accordion-collapse collapse">
                                            <div class="accordion-body resourceDetails row" data-resourceId="<?php echo $_smarty_tpl->getValue('id');?>
">
                                                <div class="col-12 col-sm-5">
                                                    <input type="hidden" class="id" value="<?php echo $_smarty_tpl->getValue('id');?>
" />
                                                    <div class="row gy-2">
                                                        <div class="col-sm-3 col-6 resourceImage">
                                                            <div class="">
                                                                <?php if ($_smarty_tpl->getValue('resource')->HasImage()) {?>

                                                                    <div id="resourceImageCarousel" class="carousel slide">
                                                                        <div class="carousel-inner">
                                                                            <div class="carousel-item active">
                                                                                <img src="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('resource_image')->handle(array('image'=>$_smarty_tpl->getValue('resource')->GetImage()), $_smarty_tpl);?>
"
                                                                                    alt="<?php echo $_smarty_tpl->getValue('resource')->GetName();?>
"
                                                                                    class="rounded d-block w-100" />
                                                                            </div>
                                                                            <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('resource')->GetImages(), 'image');
$foreach2DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('image')->value) {
$foreach2DoElse = false;
?>
                                                                                <div class="carousel-item">
                                                                                    <img src="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('resource_image')->handle(array('image'=>$_smarty_tpl->getValue('image')), $_smarty_tpl);?>
"
                                                                                        alt="<?php echo $_smarty_tpl->getValue('resource')->GetName();?>
"
                                                                                        class="rounded d-block w-100" />
                                                                                </div>
                                                                            <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                                                                        </div>

                                                                        <div class="carousel-indicators">
                                                                            <?php if ($_smarty_tpl->getSmarty()->getModifierCallback('count')($_smarty_tpl->getValue('resource')->GetImages()) > 0) {?>
                                                                                <?php $_smarty_tpl->assign('slide', 1, false, NULL);?>
                                                                                <button type="button"
                                                                                    data-bs-target="#resourceImageCarousel"
                                                                                    data-bs-slide-to="0" class="active"></button>
                                                                                <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('resource')->GetImages(), 'image');
$foreach3DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('image')->value) {
$foreach3DoElse = false;
?>
                                                                                    <button type="button"
                                                                                        data-bs-target="#resourceImageCarousel"
                                                                                        data-bs-slide-to="<?php echo $_smarty_tpl->getValue('slide');?>
"></button>
                                                                                    <?php $_smarty_tpl->assign('slide', $_smarty_tpl->getValue('slide')+1, false, NULL);?>
                                                                                <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                                                                            <?php }?>
                                                                        </div>
                                                                    </div>
                                                                <?php } else { ?>
                                                                    <div class="text-center">
                                                                        <div
                                                                            class="noImage w-100 bg-light border rounded-3 mx-auto">
                                                                            <span class="bi bi-image fs-1"></span>
                                                                        </div>
                                                                    </div>
                                                                <?php }?>
                                                            </div>
                                                            <div class="text-center mt-4">
                                                                <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceColor'), $_smarty_tpl);?>

                                                                <div class="border rounded-1 mx-auto w-100"
                                                                    style="height: 23px;background-color:<?php if ($_smarty_tpl->getValue('resource')->HasColor()) {
echo $_smarty_tpl->getValue('resource')->GetColor();
} else { ?>#ffffff<?php }?>">
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-9 col-6">
                                                            <div class="title resourceNameField fs-5 fw-bold">
                                                                <?php echo $_smarty_tpl->getValue('resource')->GetName();?>
</div>
                                                            <div>
                                                                <label class="inline fw-bold">ResourceId:</label>
                                                                <span><?php echo $_smarty_tpl->getValue('id');?>
</span>
                                                            </div>
                                                            <div>
                                                                <label class="inline fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Status'), $_smarty_tpl);?>
</label>
                                                                <?php if ($_smarty_tpl->getValue('resource')->IsAvailable()) {?>
                                                                    <span><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Available'), $_smarty_tpl);?>
<i
                                                                            class="bi bi-check-circle-fill text-success ms-1"></i></span>
                                                                <?php } elseif ($_smarty_tpl->getValue('resource')->IsUnavailable()) {?>
                                                                    <span><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Unavailable'), $_smarty_tpl);?>
<i
                                                                            class="bi bi-exclamation-circle-fill text-warning ms-1"></i></span>
                                                                <?php } else { ?>
                                                                    <span><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Hidden'), $_smarty_tpl);?>
<i
                                                                            class="bi bi-x-circle-fill text-danger ms-1"></i></span>
                                                                <?php }?>
                                                                <?php if ($_smarty_tpl->getSmarty()->getModifierCallback('array_key_exists')($_smarty_tpl->getValue('resource')->GetStatusReasonId(),$_smarty_tpl->getValue('StatusReasons'))) {?>
                                                                    <span
                                                                        class="statusReason"><?php echo $_smarty_tpl->getValue('StatusReasons')[$_smarty_tpl->getValue('resource')->GetStatusReasonId()]->Description();?>
</span>
                                                                <?php }?>
                                                            </div>

                                                            <div>
                                                                <label class="inline fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Schedule'), $_smarty_tpl);?>
</label>
                                                                <span><?php echo $_smarty_tpl->getValue('Schedules')[$_smarty_tpl->getValue('resource')->GetScheduleId()]->GetName();?>
</span>
                                                            </div>

                                                            <div>
                                                                <label
                                                                    class="inline fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceType'), $_smarty_tpl);?>
</label>
                                                                <span>
                                                                    <?php if ($_smarty_tpl->getValue('resource')->HasResourceType()) {?>
                                                                        <?php echo $_smarty_tpl->getValue('ResourceTypes')[$_smarty_tpl->getValue('resource')->GetResourceTypeId()]->Name();?>

                                                                    <?php } else { ?>
                                                                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'NoResourceTypeLabel'), $_smarty_tpl);?>

                                                                    <?php }?>
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <label class="inline fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'SortOrder'), $_smarty_tpl);?>
</label>
                                                                <span><?php echo (($tmp = $_smarty_tpl->getValue('resource')->GetSortOrder() ?? null)===null||$tmp==='' ? "0" ?? null : $tmp);?>
</span>
                                                            </div>
                                                            <div>
                                                                <label class="inline fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Location'), $_smarty_tpl);?>
</label>
                                                                <span>
                                                                    <?php if ($_smarty_tpl->getValue('resource')->HasLocation()) {?>
                                                                        <?php echo $_smarty_tpl->getValue('resource')->GetLocation();?>

                                                                    <?php } else { ?>
                                                                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'NoLocationLabel'), $_smarty_tpl);?>

                                                                    <?php }?>
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <label class="inline fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Contact'), $_smarty_tpl);?>
</label>
                                                                <span>
                                                                    <?php if ($_smarty_tpl->getValue('resource')->HasContact()) {?>
                                                                        <?php echo $_smarty_tpl->getValue('resource')->GetContact();?>

                                                                    <?php } else { ?>
                                                                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'NoContactLabel'), $_smarty_tpl);?>

                                                                    <?php }?>
                                                                </span>
                                                            </div>
                                                            <div>
                                                                <label
                                                                    class="inline fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Description'), $_smarty_tpl);?>
</label>
                                                                <?php if ($_smarty_tpl->getValue('resource')->HasDescription()) {?>
                                                                    <?php $_smarty_tpl->assign('description', $_smarty_tpl->getValue('resource')->GetDescription(), false, NULL);?>
                                                                <?php } else { ?>
                                                                    <?php $_smarty_tpl->assign('description', '', false, NULL);?>
                                                                <?php }?>
                                                                <div class="descriptionValue"><?php if ($_smarty_tpl->getValue('resource')->HasDescription()) {
echo htmlspecialchars_decode($_smarty_tpl->getValue('description'), ENT_QUOTES);
} else {
echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'NoDescriptionLabel'), $_smarty_tpl);
}?></div>
                                                            </div>
                                                            <div>
                                                                <label class="inline fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Notes'), $_smarty_tpl);?>
</label>
                                                                <div class="notesValue">
                                                                    <?php if ($_smarty_tpl->getValue('resource')->HasNotes()) {?>
                                                                        <?php echo htmlspecialchars_decode($_smarty_tpl->getValue('resource')->GetNotes(), ENT_QUOTES);?>

                                                                    <?php } else { ?>
                                                                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'NoNotesLabel'), $_smarty_tpl);?>

                                                                    <?php }?>
                                                                </div>
                                                            </div>
                                                            <div>
                                                                <label
                                                                    class="inline fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceAdministrator'), $_smarty_tpl);?>
</label>
                                                                <span><?php echo $_smarty_tpl->getValue('ResourceAdminGroup')[$_smarty_tpl->getValue('resource')->GetAdminGroupId()]->Name;?>
</span>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>


                                                <div class="col-12 col-sm-7">
                                                    <div class="row">
                                                        <div class="col-sm-6 col-12">
                                                            <div class="mb-4">
                                                                <span class="fs-6 fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Duration'), $_smarty_tpl);?>
</span>
                                                                <div class="durationPlaceHolder">
                                                                    <?php $_smarty_tpl->renderSubTemplate("file:Admin/Resources/manage_resources_duration.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('resource'=>$_smarty_tpl->getValue('resource')), (int) 0, $_smarty_current_dir);
?>
                                                                </div>
                                                            </div>

                                                            <?php if ($_smarty_tpl->getValue('CreditsEnabled')) {?>
                                                                <div class="mb-4">
                                                                    <span class="fs-6 fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Credits'), $_smarty_tpl);?>
</span>
                                                                    <div class="creditsPlaceHolder">
                                                                        <?php $_smarty_tpl->renderSubTemplate("file:Admin/Resources/manage_resources_credits.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('resource'=>$_smarty_tpl->getValue('resource')), (int) 0, $_smarty_current_dir);
?>
                                                                    </div>
                                                                </div>
                                                            <?php }?>

                                                            <div style="mb-4">
                                                                <span class="fs-6 fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Capacity'), $_smarty_tpl);?>
</span>
                                                                <div class="capacityPlaceHolder">
                                                                    <?php $_smarty_tpl->renderSubTemplate("file:Admin/Resources/manage_resources_capacity.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('resource'=>$_smarty_tpl->getValue('resource')), (int) 0, $_smarty_current_dir);
?>
                                                                </div>
                                                            </div>

                                                        </div>

                                                        <div class="col-sm-6 col-12">
                                                            <div style="mb-4">
                                                                <span class="fs-6 fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Access'), $_smarty_tpl);?>
</span>
                                                                <div class="accessPlaceHolder">
                                                                    <?php $_smarty_tpl->renderSubTemplate("file:Admin/Resources/manage_resources_access.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('resource'=>$_smarty_tpl->getValue('resource')), (int) 0, $_smarty_current_dir);
?>
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-6 col-12 mt-4">
                                                            <span class="fs-6 fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'PermissionType'), $_smarty_tpl);?>
</span>
                                                            <div class="resourcePermissionTypePlaceHolder">
                                                                <?php if ($_smarty_tpl->getValue('ResourcePermissionTypes')[$_smarty_tpl->getValue('resource')->GetId()] == 0) {?>
                                                                    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'FullAccess'), $_smarty_tpl);?>

                                                                <?php } else { ?>
                                                                    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ViewOnly'), $_smarty_tpl);?>

                                                                <?php }?>
                                                            </div>
                                                        </div>

                                                        <div class="col-sm-6 col-12 mt-4">
                                                            <span class="fs-6 fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceGroups'), $_smarty_tpl);?>
</span>
                                                            <div class="resourceGroupsPlaceHolder">
                                                                <?php if ($_smarty_tpl->getSmarty()->getModifierCallback('count')((($tmp = $_smarty_tpl->getValue('resource')->GetResourceGroupIds() ?? null)===null||$tmp==='' ? array() ?? null : $tmp)) == 0) {?>
                                                                    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'None'), $_smarty_tpl);?>

                                                                <?php }?>
                                                                <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('resource')->GetResourceGroupIds(), 'resourceGroupId', false, NULL, 'eachGroup', array (
  'last' => true,
  'iteration' => true,
  'total' => true,
));
$foreach4DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('resourceGroupId')->value) {
$foreach4DoElse = false;
$_smarty_tpl->tpl_vars['__smarty_foreach_eachGroup']->value['iteration']++;
$_smarty_tpl->tpl_vars['__smarty_foreach_eachGroup']->value['last'] = $_smarty_tpl->tpl_vars['__smarty_foreach_eachGroup']->value['iteration'] === $_smarty_tpl->tpl_vars['__smarty_foreach_eachGroup']->value['total'];
?>
                                                                    <span class="resourceGroupId"
                                                                        data-value="<?php echo $_smarty_tpl->getValue('resourceGroupId');?>
"><?php echo $_smarty_tpl->getValue('ResourceGroup')[$_smarty_tpl->getValue('resourceGroupId')]->name;?>
</span><?php if (!($_smarty_tpl->getValue('__smarty_foreach_eachGroup')['last'] ?? null)) {?>,
                                                                    <?php }?>
                                                                <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                                                            </div>
                                                        </div>

                                                        <div class="col-12 mt-2">
                                                            <div class="fs-6 fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Public'), $_smarty_tpl);?>
</div>
                                                            <div class="publicSettingsPlaceHolder">
                                                                <?php $_smarty_tpl->renderSubTemplate("file:Admin/Resources/manage_resources_public.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('resource'=>$_smarty_tpl->getValue('resource'),'modeEdit'=>true), (int) 0, $_smarty_current_dir);
?>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>

                                                <div class="customAttributes">
                                                    <?php if ($_smarty_tpl->getSmarty()->getModifierCallback('count')((($tmp = $_smarty_tpl->getValue('AttributeList') ?? null)===null||$tmp==='' ? array() ?? null : $tmp)) > 0) {?>
                                                        <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('AttributeList'), 'attribute');
$foreach5DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('attribute')->value) {
$foreach5DoElse = false;
?>
                                                            <?php $_smarty_tpl->renderSubTemplate('file:Admin/InlineAttributeEdit.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('id'=>$_smarty_tpl->getValue('id'),'attribute'=>$_smarty_tpl->getValue('attribute'),'value'=>$_smarty_tpl->getValue('resource')->GetAttributeValue($_smarty_tpl->getValue('attribute')->Id())), (int) 0, $_smarty_current_dir);
?>
                                                        <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                                                    <?php }?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                    </tbody>
                </table>
            <?php } else { ?>
                <h3 class="text-center"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'NoResourcesToView'), $_smarty_tpl);?>
</h3>
            <?php }?>
        </div>
    </div>

    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('csrf_token')->handle(array(), $_smarty_tpl);?>


    <?php $_smarty_tpl->renderSubTemplate("file:javascript-includes.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('DataTable'=>true), (int) 0, $_smarty_current_dir);
?>
    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('datatable')->handle(array('tableId'=>$_smarty_tpl->getValue('tableId')), $_smarty_tpl);?>

    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"search-clear.js"), $_smarty_tpl);?>

</div>


<?php $_smarty_tpl->renderSubTemplate('file:globalfooter.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
