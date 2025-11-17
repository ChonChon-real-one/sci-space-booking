<?php
/* Smarty version 5.6.0, created on 2025-11-17 10:42:02
  from 'file:register.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691aedeabf4944_51508438',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'dbff06c15f0ed8e9b0ce9bc5e5964ab623626bc2' => 
    array (
      0 => 'register.tpl',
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
function content_691aedeabf4944_51508438 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl';
$_smarty_tpl->renderSubTemplate('file:globalheader.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('Validator'=>true), (int) 0, $_smarty_current_dir);
?>

<div id="page-register">

    <div id="registration-box" class="default-box col-12 col-sm-8 mx-auto">
        <div class="card shadow mb-3">
            <div class="card-body mx-3">
                <form method="post" ajaxAction="<?php echo RegisterActions::Register;?>
" id="form-register"
                    action="<?php echo $_SERVER['SCRIPT_NAME'];?>
" role="form" data-bv-submitbuttons='button[type="submit"]'
                    data-bv-onerror="enableButton" data-bv-onsuccess="enableButton" data-bv-live="enabled">

                    <h1 class="text-center border-bottom"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'RegisterANewAccount'), $_smarty_tpl);?>
</h1>

                    <div class="error d-none" id="registrationError">
                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'UnknownError'), $_smarty_tpl);?>

                    </div>


                    <div class="validationSummary alert alert-danger d-none" id="validationErrors">
                        <ul>
                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('async_validator')->handle(array('id'=>"uniqueemail",'key'=>"UniqueEmailRequired"), $_smarty_tpl);?>

                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('async_validator')->handle(array('id'=>"uniqueusername",'key'=>"UniqueUsernameRequired"), $_smarty_tpl);?>

                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('async_validator')->handle(array('id'=>"username",'key'=>"UserNameRequired"), $_smarty_tpl);?>

                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('async_validator')->handle(array('id'=>"emailformat",'key'=>"ValidEmailRequired"), $_smarty_tpl);?>

                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('async_validator')->handle(array('id'=>"fname",'key'=>"FirstNameRequired"), $_smarty_tpl);?>

                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('async_validator')->handle(array('id'=>"lname",'key'=>"LastNameRequired"), $_smarty_tpl);?>

                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('async_validator')->handle(array('id'=>"passwordmatch",'key'=>"PwMustMatch"), $_smarty_tpl);?>

                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('async_validator')->handle(array('id'=>"passwordcomplexity",'key'=>''), $_smarty_tpl);?>

                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('async_validator')->handle(array('id'=>"captcha",'key'=>"CaptchaMustMatch"), $_smarty_tpl);?>

                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('async_validator')->handle(array('id'=>"additionalattributes",'key'=>''), $_smarty_tpl);?>

                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('async_validator')->handle(array('id'=>"requiredEmailDomain",'key'=>"InvalidEmailDomain"), $_smarty_tpl);?>

                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('async_validator')->handle(array('id'=>"termsOfService",'key'=>"TermsOfServiceError"), $_smarty_tpl);?>

                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('async_validator')->handle(array('id'=>"phoneRequired",'key'=>"PhoneRequired"), $_smarty_tpl);?>

                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('async_validator')->handle(array('id'=>"positionRequired",'key'=>"PositionRequired"), $_smarty_tpl);?>

                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('async_validator')->handle(array('id'=>"organizationRequired",'key'=>"OrganizationRequired"), $_smarty_tpl);?>

                        </ul>
                    </div>

                    <div class="row gy-2">
                        <div class="col-12 col-sm-6" id="username">
                            <div class="form-group">
                                <label class="reg fw-bold" for="login"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Username"), $_smarty_tpl);?>
<i
                                        class="bi bi-asterisk text-danger align-top"
                                        style="font-size: 0.5rem;"></i></label>
                                <?php ob_start();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'UserNameRequired'), $_smarty_tpl);
$_prefixVariable1=ob_get_clean();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('textbox')->handle(array('name'=>"LOGIN",'value'=>"Login",'required'=>"required",'class'=>"has-feedback",'data-bv-notempty'=>"true",'data-bv-notempty-message'=>$_prefixVariable1), $_smarty_tpl);?>

                            </div>
                        </div>

                        <div class="col-12 col-sm-6" id="email">
                            <div class="form-group">
                                <label class="reg fw-bold" for="email"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Email"), $_smarty_tpl);?>
<i
                                        class="bi bi-asterisk text-danger align-top"
                                        style="font-size: 0.5rem;"></i></label>
                                <?php ob_start();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ValidEmailRequired'), $_smarty_tpl);
$_prefixVariable2=ob_get_clean();
ob_start();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ValidEmailRequired'), $_smarty_tpl);
$_prefixVariable3=ob_get_clean();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('textbox')->handle(array('type'=>"email",'name'=>"EMAIL",'class'=>"input",'value'=>"Email",'required'=>"required",'data-bv-notempty'=>"true",'data-bv-notempty-message'=>$_prefixVariable2,'data-bv-emailaddress'=>"true",'data-bv-emailaddress-message'=>$_prefixVariable3), $_smarty_tpl);?>

                            </div>
                        </div>

                        <div class="col-12 col-sm-6" id="password">
                            <div class="form-group">
                                <label class="reg fw-bold" for="password"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Password"), $_smarty_tpl);?>
<i
                                        class="bi bi-asterisk text-danger align-top"
                                        style="font-size: 0.5rem;"></i></label>
                                <?php ob_start();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'PwMustMatch'), $_smarty_tpl);
$_prefixVariable4=ob_get_clean();
ob_start();
echo FormKeys::PASSWORD_CONFIRM;
$_prefixVariable5=ob_get_clean();
ob_start();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'PwMustMatch'), $_smarty_tpl);
$_prefixVariable6=ob_get_clean();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('textbox')->handle(array('type'=>"password",'name'=>"PASSWORD",'value'=>'','required'=>"required",'data-bv-notempty'=>"true",'data-bv-notempty-message'=>$_prefixVariable4,'data-bv-identical'=>"true",'data-bv-identical-field'=>$_prefixVariable5,'data-bv-identical-message'=>$_prefixVariable6), $_smarty_tpl);?>

                            </div>
                        </div>

                        <div class="col-12 col-sm-6" id="password-confirm">
                            <div class="form-group">
                                <label class="reg fw-bold"
                                    for="passwordConfirm"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"PasswordConfirmation"), $_smarty_tpl);?>
<i
                                        class="bi bi-asterisk text-danger align-top"
                                        style="font-size: 0.5rem;"></i></label>
                                <?php ob_start();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'PwMustMatch'), $_smarty_tpl);
$_prefixVariable7=ob_get_clean();
ob_start();
echo FormKeys::PASSWORD;
$_prefixVariable8=ob_get_clean();
ob_start();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'PwMustMatch'), $_smarty_tpl);
$_prefixVariable9=ob_get_clean();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('textbox')->handle(array('type'=>"password",'name'=>"PASSWORD_CONFIRM",'value'=>'','required'=>"required",'data-bv-notempty'=>"true",'data-bv-notempty-message'=>$_prefixVariable7,'data-bv-identical'=>"true",'data-bv-identical-field'=>$_prefixVariable8,'data-bv-identical-message'=>$_prefixVariable9), $_smarty_tpl);?>

                            </div>
                        </div>

                        <div class="col-12 col-sm-6" id="first-name">
                            <div class="form-group">
                                <label class="reg fw-bold" for="fname"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"FirstName"), $_smarty_tpl);?>
<i
                                        class="bi bi-asterisk text-danger align-top"
                                        style="font-size: 0.5rem;"></i></label>
                                <?php ob_start();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'FirstNameRequired'), $_smarty_tpl);
$_prefixVariable10=ob_get_clean();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('textbox')->handle(array('name'=>"FIRST_NAME",'class'=>"input",'value'=>"FirstName",'required'=>"required",'data-bv-notempty'=>"true",'data-bv-notempty-message'=>$_prefixVariable10), $_smarty_tpl);?>

                            </div>
                        </div>
                        <div class="col-12 col-sm-6" id="last-name">
                            <div class="form-group">
                                <label class="reg fw-bold" for="lname"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"LastName"), $_smarty_tpl);?>
<i
                                        class="bi bi-asterisk text-danger align-top"
                                        style="font-size: 0.5rem;"></i></label>
                                <?php ob_start();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'LastNameRequired'), $_smarty_tpl);
$_prefixVariable11=ob_get_clean();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('textbox')->handle(array('name'=>"LAST_NAME",'class'=>"input",'value'=>"LastName",'required'=>"required",'data-bv-notempty'=>"true",'data-bv-notempty-message'=>$_prefixVariable11), $_smarty_tpl);?>

                            </div>
                        </div>

                        <div class="col-12 col-sm-6" id="default-page">
                            <div class="form-group">
                                <label class="reg fw-bold" for="homepage"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"DefaultPage"), $_smarty_tpl);?>
</label>
                                <select <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'DEFAULT_HOMEPAGE'), $_smarty_tpl);?>
 id="homepage" class="form-select">
                                    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('html_options')->handle(array('values'=>$_smarty_tpl->getValue('HomepageValues'),'output'=>$_smarty_tpl->getValue('HomepageOutput'),'selected'=>$_smarty_tpl->getValue('Homepage')), $_smarty_tpl);?>

                                </select>
                            </div>

                        </div>
                        <div class="col-12 col-sm-6" id="timezone">
                            <label class="reg fw-bold" for="timezoneDropDown"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Timezone"), $_smarty_tpl);?>
</label>

                            <div class="input-group">
                                <span class="input-group-text"><a href="#" id="detectTimezone" class="link-primary"
                                        title="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Detect'), $_smarty_tpl);?>
"><i class="bi bi-clock"></i></a></span>
                                <select <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'TIMEZONE'), $_smarty_tpl);?>
 class="form-select" id="timezoneDropDown">
                                    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('html_options')->handle(array('values'=>$_smarty_tpl->getValue('TimezoneValues'),'output'=>$_smarty_tpl->getValue('TimezoneOutput'),'selected'=>$_smarty_tpl->getValue('Timezone')), $_smarty_tpl);?>

                                </select>
                            </div>
                        </div>

                        <?php if ($_smarty_tpl->getValue('RequirePhone') || !$_smarty_tpl->getValue('HidePhone')) {?>
                            <div class="col-12 col-sm-6" id="phone">
                                <div class="form-group">
                                    <label class="reg fw-bold" for="phone"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Phone"), $_smarty_tpl);
if ($_smarty_tpl->getValue('RequirePhone')) {?><i
                                                class="bi bi-asterisk text-danger align-top"
                                            style="font-size: 0.5rem;"></i><?php }?></label>
                                    <input type="text" id="phone" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>"PHONE"), $_smarty_tpl);?>
 class="form-control" size="20"
                                        <?php if ($_smarty_tpl->getValue('RequirePhone')) {?>required="required" data-bv-notempty="true"
                                        data-bv-notempty-message="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'PhoneRequired'), $_smarty_tpl);?>
" <?php }?> />
                                </div>
                            </div>
                        <?php }?>

                        <?php if ($_smarty_tpl->getValue('RequireOrganization') || !$_smarty_tpl->getValue('HideOrganization')) {?>
                            <div class="col-12 col-sm-6" id="organization">
                                <div class="form-group">
                                    <label class="reg fw-bold"
                                        for="txtOrganization"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Organization"), $_smarty_tpl);
if ($_smarty_tpl->getValue('RequireOrganization')) {?><i
                                                class="bi bi-asterisk text-danger align-top"
                                            style="font-size: 0.5rem;"></i><?php }?></label>
                                    <input type="text" id="txtOrganization" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>"ORGANIZATION"), $_smarty_tpl);?>

                                        class="form-control" size="20" <?php if ($_smarty_tpl->getValue('RequireOrganization')) {?>required="required"
                                            data-bv-notempty="true"
                                        data-bv-notempty-message="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'OrganizationRequired'), $_smarty_tpl);?>
" <?php }?> />
                                </div>
                            </div>
                        <?php }?>

                        <?php if ($_smarty_tpl->getValue('RequirePosition') || !$_smarty_tpl->getValue('HidePosition')) {?>
                            <div class="col-12 col-sm-6 " id="position">
                                <div class="form-group">
                                    <label class="reg fw-bold"
                                        for="txtPosition"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Position"), $_smarty_tpl);
if ($_smarty_tpl->getValue('RequirePosition')) {?><i
                                                class="bi bi-asterisk text-danger align-top"
                                            style="font-size: 0.5rem;"></i><?php }?></label>
                                    <input type="text" id="txtPosition" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>"POSITION"), $_smarty_tpl);?>
 class="form-control"
                                        size="20" <?php if ($_smarty_tpl->getValue('RequirePosition')) {?>required="required" data-bv-notempty="true"
                                        data-bv-notempty-message="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'PositionRequired'), $_smarty_tpl);?>
" <?php }?> />
                                </div>
                            </div>
                        <?php }?>

                        <div class="col-12 col-sm-6">
                            <?php if ($_smarty_tpl->getSmarty()->getModifierCallback('count')((($tmp = $_smarty_tpl->getValue('Attributes') ?? null)===null||$tmp==='' ? array() ?? null : $tmp)) > 0) {?>
                                <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('control')->handle(array('type'=>"AttributeControl",'attribute'=>$_smarty_tpl->getValue('Attributes')[0]), $_smarty_tpl);?>

                            <?php }?>
                        </div>

                    </div>

                    <?php if ($_smarty_tpl->getSmarty()->getModifierCallback('count')((($tmp = $_smarty_tpl->getValue('Attributes') ?? null)===null||$tmp==='' ? array() ?? null : $tmp)) > 1) {?>
                        <div class="col-12 col-sm-6">
                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('control')->handle(array('type'=>"AttributeControl",'attribute'=>$_smarty_tpl->getValue('Attributes')[$_smarty_tpl->getValue('i')]), $_smarty_tpl);?>

                        </div>
                    <?php }?>

                    <?php if ($_smarty_tpl->getValue('EnableCaptcha')) {?>
                        <div class="">
                            <div class="mb-2">
                                <div class="form-group text-center">
                                    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('control')->handle(array('type'=>"CaptchaControl"), $_smarty_tpl);?>

                                </div>
                            </div>
                        </div>
                    <?php } else { ?>
                        <input type="hidden" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'CAPTCHA'), $_smarty_tpl);?>
 value="" />
                    <?php }?>

                    <?php if ($_smarty_tpl->getValue('Terms') != null) {?>
                        <div class="" id=" termsAndConditions">
                            <div class="mb-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="termsAndConditionsAcknowledgement"
                                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'TOS_ACKNOWLEDGEMENT'), $_smarty_tpl);?>
 />
                                    <label class="form-check-label"
                                        for="termsAndConditionsAcknowledgement"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'IAccept'), $_smarty_tpl);?>
</label>
                                    <a href="<?php echo $_smarty_tpl->getValue('Terms')->DisplayUrl();?>
" class="link-primary"
                                        target="_blank"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'TheTermsOfService'), $_smarty_tpl);?>
</a>
                                </div>
                            </div>
                        </div>
                    <?php }?>

                    <div class="d-grid gap-2 mt-3">
                        <button type="submit" name="<?php echo Actions::REGISTER;?>
" value="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Register'), $_smarty_tpl);?>
"
                            class="btn btn-primary" id="btnUpdate"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Register'), $_smarty_tpl);?>
</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <?php $_smarty_tpl->renderSubTemplate("file:javascript-includes.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('Validator'=>true), (int) 0, $_smarty_current_dir);
?>

    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"ajax-helpers.js"), $_smarty_tpl);?>

    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"autocomplete.js"), $_smarty_tpl);?>

    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"registration.js"), $_smarty_tpl);?>


    <?php echo '<script'; ?>
 type="text/javascript">
        function enableButton() {
            $('#form-register').find('button').removeAttr('disabled');
        }

        $(document).ready(function() {
            $('#detectTimezone').on('click', function(e) {
                e.preventDefault();

                const timezone = Intl.DateTimeFormat().resolvedOptions().timeZone || "UTC";

                $('#timezoneDropDown').val(timezone);
            });

            var registrationPage = new Registration();
            registrationPage.init();

            var $frmRegister = $('#form-register');

            $frmRegister.on('init.field.bv', function(e, data) {
                    var $parent = data.element.parents('.form-group');
                    var $icon = $parent.find('.form-control-feedback[data-bv-icon-for="' + data.field +
                        '"]');
                    var validators = data.bv.getOptions(data.field).validators;

                    if (validators.notEmpty) {
                        $icon.addClass('bi bi-asterisk');
                    }
                })
                .off('success.form.bv')
                .on('success.form.bv', function(e) {
                    e.preventDefault();
                });

            $frmRegister.bootstrapValidator();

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
