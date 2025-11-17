<?php
/* Smarty version 5.6.0, created on 2025-11-17 15:59:24
  from 'file:Ajax/resourcedetails.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691b384c40b9f6_05427383',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '5561cc3d06fa3530a26618732ccb010fdd71682f' => 
    array (
      0 => 'Ajax/resourcedetails.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_691b384c40b9f6_05427383 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Ajax';
?><div id="resourceDetailsPopup">
    <div class="card shadow-sm">
        <?php $_smarty_tpl->assign('headerStyle', '', false, NULL);?>
        <?php if (!( !$_smarty_tpl->hasVariable('color') || empty($_smarty_tpl->getValue('color')))) {?>
            <?php $_smarty_tpl->assign('headerStyle', " style=\"background-color:".((string)$_smarty_tpl->getValue('color')).";color:".((string)$_smarty_tpl->getValue('textColor')).";\"", false, NULL);?>
        <?php }?>
        <div class="resourceNameTitle card-header clearfix" <?php echo $_smarty_tpl->getValue('headerStyle');?>
>
            <h5 class="float-start"><?php echo $_smarty_tpl->getValue('resourceName');?>
</h5>
            <a href="#" class="btn btn-close d-sm-inline-block d-md-none hideResourceDetailsPopup float-end"
                aria-label="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Close'), $_smarty_tpl);?>
"></a>
        </div>
        <div class="card-body row">
            <?php $_smarty_tpl->assign('class', 'col-md-6', false, NULL);?>
            <?php if ($_smarty_tpl->getValue('imageUrl') != '') {?>
                <?php $_smarty_tpl->assign('class', 'col-md-5', false, NULL);?>

                <div class="resourceImage col-md-2">
                    <div id="resourceImageCarousel" class="carousel slide h-100" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('resource_image')->handle(array('image'=>$_smarty_tpl->getValue('imageUrl')), $_smarty_tpl);?>
" alt="<?php echo htmlspecialchars((string)$_smarty_tpl->getValue('resourceName'), ENT_QUOTES, 'UTF-8', true);?>
"
                                    class="rounded d-block w-100" />
                            </div>
                            <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('images'), 'image');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('image')->value) {
$foreach0DoElse = false;
?>
                                <div class="carousel-item">
                                    <img src="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('resource_image')->handle(array('image'=>$_smarty_tpl->getValue('image')), $_smarty_tpl);?>
" alt="<?php echo htmlspecialchars((string)$_smarty_tpl->getValue('resourceName'), ENT_QUOTES, 'UTF-8', true);?>
"
                                        class="rounded d-block w-100" />
                                </div>
                            <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                        </div>
                        <div class="carousel-indicators">
                            <?php if ($_smarty_tpl->getSmarty()->getModifierCallback('count')($_smarty_tpl->getValue('images')) > 0) {?>
                                <?php $_smarty_tpl->assign('slide', 1, false, NULL);?>
                                <button type="button" data-bs-target="#resourceImageCarousel" data-bs-slide-to="0"
                                    class="active"></button>
                                <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('images'), 'image');
$foreach1DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('image')->value) {
$foreach1DoElse = false;
?>
                                    <button type="button" data-bs-target="#resourceImageCarousel"
                                        data-bs-slide-to="<?php echo $_smarty_tpl->getValue('slide');?>
"></button>
                                    <?php $_smarty_tpl->assign('slide', $_smarty_tpl->getValue('slide')+1, false, NULL);?>
                                <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                            <?php }?>
                        </div>
                    </div>
                </div>
            <?php }?>
            <div class="attributes <?php echo $_smarty_tpl->getValue('class');?>
">
                <span class="fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Contact'), $_smarty_tpl);?>
</span>
                <?php if ($_smarty_tpl->getValue('contactInformation') != '') {?>
                    <?php echo $_smarty_tpl->getValue('contactInformation');?>

                <?php } else { ?>
                    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'NoContactLabel'), $_smarty_tpl);?>

                <?php }?>
                <br />
                <span class="fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Location'), $_smarty_tpl);?>
</span>
                <?php if ($_smarty_tpl->getValue('locationInformation') != '') {?>
                    <?php echo $_smarty_tpl->getValue('locationInformation');?>

                <?php } else { ?>
                    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'NoLocationLabel'), $_smarty_tpl);?>

                <?php }?>
                <br />
                <span class="fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceType'), $_smarty_tpl);?>
</span>
                <?php if ($_smarty_tpl->getValue('resourceType') != '') {?>
                    <?php echo $_smarty_tpl->getValue('resourceType');?>

                <?php } else { ?>
                    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'NoResourceTypeLabel'), $_smarty_tpl);?>

                <?php }?>
                <?php if ($_smarty_tpl->getSmarty()->getModifierCallback('count')((($tmp = $_smarty_tpl->getValue('Attributes') ?? null)===null||$tmp==='' ? array() ?? null : $tmp)) > 0) {?>
                    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('Attributes'), 'attribute');
$foreach2DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('attribute')->value) {
$foreach2DoElse = false;
?>
                        <div>
                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('control')->handle(array('type'=>"AttributeControl",'attribute'=>$_smarty_tpl->getValue('attribute'),'readonly'=>true), $_smarty_tpl);?>

                        </div>
                    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                <?php }?>
                <?php if ($_smarty_tpl->getValue('ResourceTypeAttributes') && $_smarty_tpl->getSmarty()->getModifierCallback('count')((($tmp = $_smarty_tpl->getValue('ResourceTypeAttributes') ?? null)===null||$tmp==='' ? array() ?? null : $tmp)) > 0) {?>
                    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('ResourceTypeAttributes'), 'attribute');
$foreach3DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('attribute')->value) {
$foreach3DoElse = false;
?>
                        <div>
                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('control')->handle(array('type'=>"AttributeControl",'attribute'=>$_smarty_tpl->getValue('attribute'),'readonly'=>true), $_smarty_tpl);?>

                        </div>
                    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                <?php }?>
            </div>
            <div class="settings <?php echo $_smarty_tpl->getValue('class');?>
">
                <div>
                    <?php if ($_smarty_tpl->getValue('minimumDuration') != '') {?>
                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceMinLength','args'=>$_smarty_tpl->getValue('minimumDuration')), $_smarty_tpl);?>

                    <?php } else { ?>
                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceMinLengthNone'), $_smarty_tpl);?>

                    <?php }?>
                </div>
                <div>
                    <?php if ($_smarty_tpl->getValue('maximumDuration') != '') {?>
                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceMaxLength','args'=>$_smarty_tpl->getValue('maximumDuration')), $_smarty_tpl);?>

                    <?php } else { ?>
                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceMaxLengthNone'), $_smarty_tpl);?>

                    <?php }?>
                </div>
                <div>
                    <?php if ($_smarty_tpl->getValue('requiresApproval')) {?>
                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceRequiresApproval'), $_smarty_tpl);?>

                    <?php } else { ?>
                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceRequiresApprovalNone'), $_smarty_tpl);?>

                    <?php }?>
                </div>
                <div>
                    <?php if ($_smarty_tpl->getValue('minimumNotice') != '') {?>
                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceMinNotice','args'=>$_smarty_tpl->getValue('minimumNotice')), $_smarty_tpl);?>

                    <?php } else { ?>
                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceMinNoticeNone'), $_smarty_tpl);?>

                    <?php }?>
                </div>
                <div>
                    <?php if ($_smarty_tpl->getValue('maximumNotice') != '') {?>
                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceMaxNotice','args'=>$_smarty_tpl->getValue('maximumNotice')), $_smarty_tpl);?>

                    <?php } else { ?>
                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceMaxNoticeNone'), $_smarty_tpl);?>

                    <?php }?>
                </div>
                <div>
                    <?php if ($_smarty_tpl->getValue('allowMultiday')) {?>
                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceAllowMultiDay'), $_smarty_tpl);?>

                    <?php } else { ?>
                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceNotAllowMultiDay'), $_smarty_tpl);?>

                    <?php }?>
                </div>
                <div>
                    <?php if ($_smarty_tpl->getValue('maxParticipants') != '') {?>
                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceCapacity','args'=>$_smarty_tpl->getValue('maxParticipants')), $_smarty_tpl);?>

                    <?php } else { ?>
                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceCapacityNone'), $_smarty_tpl);?>

                    <?php }?>
                </div>

                <?php if ($_smarty_tpl->getValue('autoReleaseMinutes') != '') {?>
                    <div>
                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'AutoReleaseNotification','args'=>$_smarty_tpl->getValue('autoReleaseMinutes')), $_smarty_tpl);?>

                    </div>
                <?php }?>
                <?php if ($_smarty_tpl->getValue('isCheckInEnabled') != '') {?>
                    <div>
                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'RequiresCheckInNotification'), $_smarty_tpl);?>

                    </div>
                <?php }?>

                <?php if ($_smarty_tpl->getValue('creditsEnabled')) {?>
                    <div>
                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'CreditUsagePerSlot','args'=>$_smarty_tpl->getValue('offPeakCredits')), $_smarty_tpl);?>

                    </div>
                    <div>
                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'PeakCreditUsagePerSlot','args'=>$_smarty_tpl->getValue('peakCredits')), $_smarty_tpl);?>

                    </div>
                <?php }?>
            </div>
            <?php $_smarty_tpl->assign('class', 'col-md-10', false, NULL);?>
            <div class="description <?php echo $_smarty_tpl->getValue('class');?>
">
                <span class="fw-bold mt-2"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Description'), $_smarty_tpl);?>
</span>
                <div class="descriptionContent px-2">
                <?php if ($_smarty_tpl->getValue('description') != '') {?>
                    <?php echo nl2br((string) $_smarty_tpl->getSmarty()->getModifierCallback('url2link')($_smarty_tpl->getSmarty()->getModifierCallback('html_entity_decode')($_smarty_tpl->getValue('description'))), (bool) 1);?>

                <?php } else { ?>
                    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'NoDescriptionLabel'), $_smarty_tpl);?>

                <?php }?>
                </div>
                <span class="fw-bold mt-2"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Notes'), $_smarty_tpl);?>
</span>                
                <div class="noteContent px-2">
                <?php if ($_smarty_tpl->getValue('notes') != '') {?>
                    <?php echo nl2br((string) $_smarty_tpl->getSmarty()->getModifierCallback('url2link')($_smarty_tpl->getSmarty()->getModifierCallback('html_entity_decode')($_smarty_tpl->getValue('notes'))), (bool) 1);?>

                <?php } else { ?>
                    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'NoNotesLabel'), $_smarty_tpl);?>

                <?php }?>
                </div>
            </div>
        </div>
    </div>
</div><?php }
}
