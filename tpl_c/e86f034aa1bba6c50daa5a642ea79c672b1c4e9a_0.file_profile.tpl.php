<?php
/* Smarty version 5.6.0, created on 2025-11-17 10:42:32
  from 'file:MyAccount/profile.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691aee080014e9_96029496',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'e86f034aa1bba6c50daa5a642ea79c672b1c4e9a' => 
    array (
      0 => 'MyAccount/profile.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:globalheader.tpl' => 1,
    'file:javascript-includes.tpl' => 1,
    'file:wait-box.tpl' => 1,
    'file:globalfooter.tpl' => 1,
  ),
))) {
function content_691aee080014e9_96029496 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\MyAccount';
$_smarty_tpl->renderSubTemplate('file:globalheader.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('Validator'=>true), (int) 0, $_smarty_current_dir);
?>

<div class="page-profile">

    <div id="profile-box" class="default-box card shadow col-12 col-sm-8 mx-auto">

        <form method="post" ajaxAction="<?php echo ProfileActions::Update;?>
" id="form-profile" class="was-validated"
            action="<?php echo $_SERVER['SCRIPT_NAME'];?>
" role="form" data-bv-submitbuttons='button[type="submit"]'
            data-bv-onerror="enableButton" data-bv-onsuccess="enableButton" data-bv-live="enabled">

            <div class="card-body">
                <h1 class="text-center border-bottom mb-2"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'EditProfile'), $_smarty_tpl);?>
</h1>

                <div class="d-none alert alert-success" role="alert" id="profileUpdatedMessage">
                    <i class="bi bi-check-circle-fill text-success"></i> <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'YourProfileWasUpdated'), $_smarty_tpl);?>

                </div>

                <div class="validationSummary alert alert-danger d-none" id="validationErrors">
                    <ul>
                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('async_validator')->handle(array('id'=>"fname",'key'=>"FirstNameRequired"), $_smarty_tpl);?>

                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('async_validator')->handle(array('id'=>"lname",'key'=>"LastNameRequired"), $_smarty_tpl);?>

                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('async_validator')->handle(array('id'=>"username",'key'=>"UserNameRequired"), $_smarty_tpl);?>

                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('async_validator')->handle(array('id'=>"emailformat",'key'=>"ValidEmailRequired"), $_smarty_tpl);?>

                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('async_validator')->handle(array('id'=>"uniqueemail",'key'=>"UniqueEmailRequired"), $_smarty_tpl);?>

                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('async_validator')->handle(array('id'=>"uniqueusername",'key'=>"UniqueUsernameRequired"), $_smarty_tpl);?>

                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('async_validator')->handle(array('id'=>"phoneRequired",'key'=>"PhoneRequired"), $_smarty_tpl);?>

                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('async_validator')->handle(array('id'=>"positionRequired",'key'=>"PositionRequired"), $_smarty_tpl);?>

                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('async_validator')->handle(array('id'=>"organizationRequired",'key'=>"OrganizationRequired"), $_smarty_tpl);?>

                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('async_validator')->handle(array('id'=>"additionalattributes",'key'=>''), $_smarty_tpl);?>

                    </ul>
                </div>

                <div class="row gy-2">
                    <div class="col-12 col-sm-6">
                        <div class="form-group">
                            <label class="reg fw-bold" for="username"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Username"), $_smarty_tpl);?>
</label>
                            <?php if ($_smarty_tpl->getValue('AllowUsernameChange')) {?>
                                <?php ob_start();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'UserNameRequired'), $_smarty_tpl);
$_prefixVariable1=ob_get_clean();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('textbox')->handle(array('name'=>"USERNAME",'value'=>"Username",'required'=>"required",'data-bv-notempty'=>"true",'autofocus'=>"autofocus",'data-bv-notempty-message'=>$_prefixVariable1), $_smarty_tpl);?>

                            <?php } else { ?>
                                <span><?php echo $_smarty_tpl->getValue('Username');?>
</span>
                                <input type="hidden" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'USERNAME'), $_smarty_tpl);?>
 value="<?php echo $_smarty_tpl->getValue('Username');?>
" />
                            <?php }?>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6">
                        <div class="form-group">
                            <label class="reg fw-bold" for="email"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Email"), $_smarty_tpl);?>
</label>
                            <?php if ($_smarty_tpl->getValue('AllowEmailAddressChange')) {?>
                                <?php ob_start();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ValidEmailRequired'), $_smarty_tpl);
$_prefixVariable2=ob_get_clean();
ob_start();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ValidEmailRequired'), $_smarty_tpl);
$_prefixVariable3=ob_get_clean();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('textbox')->handle(array('type'=>"email",'name'=>"EMAIL",'class'=>"input",'value'=>"Email",'required'=>"required",'data-bv-notempty'=>"true",'data-bv-notempty-message'=>$_prefixVariable2,'data-bv-emailaddress'=>"true",'data-bv-emailaddress-message'=>$_prefixVariable3), $_smarty_tpl);?>

                            <?php } else { ?>
                                <span><?php echo $_smarty_tpl->getValue('Email');?>
</span>
                                <input type="hidden" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'EMAIL'), $_smarty_tpl);?>
 value="<?php echo $_smarty_tpl->getValue('Email');?>
" />
                            <?php }?>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6">
                        <div class="form-group">
                            <label class="reg fw-bold" for="fname"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"FirstName"), $_smarty_tpl);?>
</label>
                            <?php if ($_smarty_tpl->getValue('AllowNameChange')) {?>
                                <?php ob_start();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'FirstNameRequired'), $_smarty_tpl);
$_prefixVariable4=ob_get_clean();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('textbox')->handle(array('name'=>"FIRST_NAME",'class'=>"input",'value'=>"FirstName",'required'=>"required",'data-bv-notempty'=>"true",'data-bv-notempty-message'=>$_prefixVariable4), $_smarty_tpl);?>

                            <?php } else { ?>
                                <span><?php echo $_smarty_tpl->getValue('FirstName');?>
</span>
                                <input type="hidden" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'FIRST_NAME'), $_smarty_tpl);?>
 value="<?php echo $_smarty_tpl->getValue('FirstName');?>
" />
                            <?php }?>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6">
                        <div class="form-group">
                            <label class="reg fw-bold" for="lname"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"LastName"), $_smarty_tpl);?>
</label>
                            <?php if ($_smarty_tpl->getValue('AllowNameChange')) {?> <?php echo $_smarty_tpl->getValue('Language');?>

                                <?php ob_start();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'LastNameRequired'), $_smarty_tpl);
$_prefixVariable5=ob_get_clean();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('textbox')->handle(array('name'=>"LAST_NAME",'class'=>"input",'value'=>"LastName",'required'=>"required",'data-bv-notempty'=>"true",'data-bv-notempty-message'=>$_prefixVariable5), $_smarty_tpl);?>

                            <?php } else { ?>
                                <span><?php echo $_smarty_tpl->getValue('LastName');?>
</span>
                                <input type="hidden" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'LAST_NAME'), $_smarty_tpl);?>
 value="<?php echo $_smarty_tpl->getValue('LastName');?>
" />
                            <?php }?>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6">
                        <div class="form-group">
                            <label class="reg fw-bold" for="homepage"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"DefaultPage"), $_smarty_tpl);?>
</label>
                            <select <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'DEFAULT_HOMEPAGE'), $_smarty_tpl);?>
 id="homepage" class="form-select">
                                <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('html_options')->handle(array('values'=>$_smarty_tpl->getValue('HomepageValues'),'output'=>$_smarty_tpl->getValue('HomepageOutput'),'selected'=>$_smarty_tpl->getValue('Homepage')), $_smarty_tpl);?>

                            </select>
                        </div>

                    </div>
                    <div class="col-12 col-sm-6">
                        <div class="form-group">
                            <label class="reg fw-bold" for="timezoneDropDown"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Timezone"), $_smarty_tpl);?>
</label>
                            <select <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'TIMEZONE'), $_smarty_tpl);?>
 class="form-select" id="timezoneDropDown">
                                <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('html_options')->handle(array('values'=>$_smarty_tpl->getValue('TimezoneValues'),'output'=>$_smarty_tpl->getValue('TimezoneOutput'),'selected'=>$_smarty_tpl->getValue('Timezone')), $_smarty_tpl);?>

                            </select>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6">
                        <div class="form-group">
                            <label class="reg fw-bold" for="phone"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Phone"), $_smarty_tpl);?>
</label>
                            <?php if ($_smarty_tpl->getValue('AllowPhoneChange')) {?>
                                <input type="text" id="phone" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>"PHONE"), $_smarty_tpl);?>
 class="form-control" size="20"
                                    value="<?php echo $_smarty_tpl->getValue('Phone');?>
" <?php if ($_smarty_tpl->getValue('RequirePhone')) {?>required="required" data-bv-notempty="true"
                                    data-bv-notempty-message="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'PhoneRequired'), $_smarty_tpl);?>
" <?php }?> />
                            <?php } else { ?>
                                <span><?php echo $_smarty_tpl->getValue('Phone');?>
</span>
                                <input type="hidden" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'PHONE'), $_smarty_tpl);?>
 value="<?php echo $_smarty_tpl->getValue('Phone');?>
" />
                            <?php }?>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6">
                        <div class="form-group">
                            <label class="reg fw-bold" for="txtOrganization"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Organization"), $_smarty_tpl);?>
</label>
                            <?php if ($_smarty_tpl->getValue('AllowOrganizationChange')) {?>
                                <input type="text" id="txtOrganization" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>"ORGANIZATION"), $_smarty_tpl);?>
 class="form-control"
                                    size="20" value="<?php echo $_smarty_tpl->getValue('Organization');?>
" <?php if ($_smarty_tpl->getValue('RequireOrganization')) {?>required="required"
                                        data-bv-notempty="true" data-bv-notempty-message="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'OrganizationRequired'), $_smarty_tpl);?>
"
                                    <?php }?> />
                            <?php } else { ?>
                                <span><?php echo $_smarty_tpl->getValue('Organization');?>
</span>
                                <input type="hidden" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'ORGANIZATION'), $_smarty_tpl);?>
 value="<?php echo $_smarty_tpl->getValue('Organization');?>
" />
                            <?php }?>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6">
                        <div class="form-group">
                            <label class="reg fw-bold" for="txtPosition"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Position"), $_smarty_tpl);?>
</label>
                            <?php if ($_smarty_tpl->getValue('AllowPositionChange')) {?>
                                <input type="text" id="txtPosition" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>"POSITION"), $_smarty_tpl);?>
 class="form-control" size="20"
                                    value="<?php echo $_smarty_tpl->getValue('Position');?>
" <?php if ($_smarty_tpl->getValue('RequirePosition')) {?>required="required" data-bv-notempty="true"
                                    data-bv-notempty-message="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'PositionRequired'), $_smarty_tpl);?>
" <?php }?> />
                            <?php } else { ?>
                                <span><?php echo $_smarty_tpl->getValue('Position');?>
</span>
                                <input type="hidden" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'POSITION'), $_smarty_tpl);?>
 value="<?php echo $_smarty_tpl->getValue('Position');?>
" />
                            <?php }?>
                        </div>
                    </div>

                    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('Attributes'), 'attribute');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('attribute')->value) {
$foreach0DoElse = false;
?>
		                <div class="col-12 col-sm-6">
            		            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('control')->handle(array('type'=>"AttributeControl",'attribute'=>$_smarty_tpl->getValue('attribute')), $_smarty_tpl);?>

                        </div>
                    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>

                    <div class="d-grid mt-3">
                        <button type="submit" class="update btn btn-primary btn-block" name="<?php echo Actions::SAVE;?>
"
                            id="btnUpdate">
                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Update'), $_smarty_tpl);?>

                        </button>
                    </div>
                </div>
            </div>
            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('csrf_token')->handle(array(), $_smarty_tpl);?>

        </form>
    </div>
    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('setfocus')->handle(array('key'=>'FIRST_NAME'), $_smarty_tpl);?>


    <?php $_smarty_tpl->renderSubTemplate("file:javascript-includes.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('Validator'=>true), (int) 0, $_smarty_current_dir);
?>
    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"ajax-helpers.js"), $_smarty_tpl);?>

    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"autocomplete.js"), $_smarty_tpl);?>

    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"profile.js"), $_smarty_tpl);?>


    <?php echo '<script'; ?>
 type="text/javascript">
        function enableButton() {
            $('#form-profile').find('button').removeAttr('disabled');
        }

        $(document).ready(function() {
            var profilePage = new Profile();
            profilePage.init();

            var profileForm = $('#form-profile');

            profileForm
                .on('init.field.bv', function(e, data) {
                    var $parent = data.element.parents('.form-group');
                    var $icon = $parent.find('.form-control-feedback[data-bv-icon-for="' + data.field +
                        '"]');
                    var validators = data.bv.getOptions(data.field).validators;

                    if (validators.notEmpty) {
                        $icon.addClass('bi bi-asterisk').show();
                    }
                })
                .off('success.form.bv')
                .on('success.form.bv', function(e) {
                    e.preventDefault();
                });

            profileForm.bootstrapValidator();

            $('#txtOrganization').orgAutoComplete("ajax/autocomplete.php?type=<?php echo AutoCompleteType::Organization;?>
");
        });
    <?php echo '</script'; ?>
>

    <div class="modal" id="waitModal" tabindex="-1" role="dialog" aria-labelledby="waitModalLabel"
        data-bs-backdrop="static" aria-hidden="true">
        <?php $_smarty_tpl->renderSubTemplate("file:wait-box.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('translateKey'=>'Working'), (int) 0, $_smarty_current_dir);
?>
    </div>

</div>
<?php $_smarty_tpl->renderSubTemplate('file:globalfooter.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
