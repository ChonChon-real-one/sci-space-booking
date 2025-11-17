<?php
/* Smarty version 5.6.0, created on 2025-11-17 10:49:41
  from 'file:Calendar/calendar.filter.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691aefb51c26e1_67272800',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '01f71a4b4e7294f9458da792621690031ba932c7' => 
    array (
      0 => 'Calendar/calendar.filter.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_691aefb51c26e1_67272800 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Calendar';
?><div class="row form-inline">
    <div id="filter" class="text-center">

        <?php if ((true && ($_smarty_tpl->hasVariable('GroupName') && null !== ($_smarty_tpl->getValue('GroupName') ?? null))) && $_smarty_tpl->getValue('GroupName')) {?>
            <span class="groupName fw-bold fs-5"><?php echo $_smarty_tpl->getValue('GroupName');?>
</span>
        <?php } else { ?>
            <div class="d-flex justify-content-center align-items-center">
                <div><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('indicator')->handle(array('id'=>'loadingIndicator'), $_smarty_tpl);?>
</div>
                <label class="fw-bold me-2" for="calendarFilter"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"ChangeCalendar"), $_smarty_tpl);?>
</label>
                <select id="calendarFilter" class="form-select w-auto">
                    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('filters')->GetFilters(), 'filter');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('filter')->value) {
$foreach0DoElse = false;
?>
                        <option value="s<?php echo $_smarty_tpl->getValue('filter')->Id();?>
" class="schedule" <?php if ($_smarty_tpl->getValue('filter')->Selected()) {?>selected="selected" <?php }?>>
                            <?php echo $_smarty_tpl->getValue('filter')->Name();?>
</option>
                        <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('filter')->GetFilters(), 'subfilter');
$foreach1DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('subfilter')->value) {
$foreach1DoElse = false;
?>
                            <option value="r<?php echo $_smarty_tpl->getValue('subfilter')->Id();?>
" class="resource" <?php if ($_smarty_tpl->getValue('subfilter')->Selected()) {?>selected="selected"
                                <?php }?>><?php echo $_smarty_tpl->getValue('subfilter')->Name();?>
</option>
                        <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                <?php }?>
            </select>
            <a href="#" id="showResourceGroups" class="link-primary ms-1"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceGroups'), $_smarty_tpl);?>
</a>
        </div>
    </div>

    <div id="resourceGroupsContainer" class="bg-white border rounded pt-2">
        <div id="resourceGroups"></div>
    </div>


    <?php if (false) {?>
        <div class="d-flex justify-content-center align-items-center my-3">
            <div class="input-group me-3">
                <label class="input-group-text fw-bold" for="ownerFilter"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Owner'), $_smarty_tpl);?>
</label>
                <input <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'USER_ID'), $_smarty_tpl);?>
 id="ownerId" type="hidden" value="<?php echo $_smarty_tpl->getValue('OwnerId');?>
" />
                <input type='search' id='ownerFilter' class="form-control input-sm search" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'OWNER_TEXT'), $_smarty_tpl);?>

                    value="<?php echo $_smarty_tpl->getValue('OwnerText');?>
" />
            </div>
            <?php if ($_smarty_tpl->getValue('AllowParticipation')) {?>
                <div class="input-group me-3">
                    <label class="input-group-text fw-bold" for="participantFilter"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Participant'), $_smarty_tpl);?>
</label>
                    <input <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'PARTICIPANT_ID'), $_smarty_tpl);?>
 id="participantId" type="hidden" value="<?php echo $_smarty_tpl->getValue('ParticipantId');?>
" /> <input
                        type='search' id='participantFilter' class="form-control input-sm search"
                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'PARTICIPANT_TEXT'), $_smarty_tpl);?>
 value="<?php echo $_smarty_tpl->getValue('ParticipantText');?>
" />
                </div>
            <?php }?>
            <div class="">
                <button id="clearUserFilter" class="btn btn-outline-secondary"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Reset'), $_smarty_tpl);?>
</button>
            </div>
        </div>
    <?php }?>

</div>

<?php echo '<script'; ?>
 type="text/javascript">
    $(function() {
        $('#calendarFilter').select2();
    });
<?php echo '</script'; ?>
><?php }
}
