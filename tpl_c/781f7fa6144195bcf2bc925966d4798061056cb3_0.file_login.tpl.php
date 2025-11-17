<?php
/* Smarty version 5.6.0, created on 2025-11-17 10:39:48
  from 'file:login.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691aed649ef523_68393205',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '781f7fa6144195bcf2bc925966d4798061056cb3' => 
    array (
      0 => 'login.tpl',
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
function content_691aed649ef523_68393205 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl';
$_smarty_tpl->renderSubTemplate('file:globalheader.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<div id="page-login">

    <?php if ($_smarty_tpl->getValue('EnableCaptcha')) {?>
        <?php $_block_repeat=true;
if (!$_smarty_tpl->getSmarty()->getBlockHandler('validation_group')) {
throw new \Smarty\Exception('block tag \'validation_group\' not callable or registered');
}

echo $_smarty_tpl->getSmarty()->getBlockHandler('validation_group')->handle(array('class'=>"alert alert-danger"), null, $_smarty_tpl, $_block_repeat);
while ($_block_repeat) {
  ob_start();
?>
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('validator')->handle(array('id'=>"captcha",'key'=>"CaptchaMustMatch"), $_smarty_tpl);?>

        <?php $_block_repeat=false;
echo $_smarty_tpl->getSmarty()->getBlockHandler('validation_group')->handle(array('class'=>"alert alert-danger"), ob_get_clean(), $_smarty_tpl, $_block_repeat);
}
?>
    <?php }?>

    <?php if ($_smarty_tpl->getSmarty()->getModifierCallback('count')((($tmp = $_smarty_tpl->getValue('Announcements') ?? null)===null||$tmp==='' ? array() ?? null : $tmp)) > 0) {?>
        <div id="announcements" class="col-sm-8 col-12 card mx-auto shadow mt-5">
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('Announcements'), 'each');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('each')->value) {
$foreach0DoElse = false;
?>
                        <li class="announcement list-group-item"><?php echo $_smarty_tpl->getSmarty()->getModifierCallback('html_entity_decode')($_smarty_tpl->getValue('each')->Text());?>
</li>
                    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                </ul>
            </div>
        </div>
    <?php }?>

    <div class="col-md-6 col-12 mx-auto mt-5">
        <form role="form" name="login" id="login" class="form-horizontal" method="post"
            action="<?php echo $_SERVER['SCRIPT_NAME'];?>
">
            <div class="card shadow mb-2">
                <div class="card-body mx-3">
                    <div id="login-box" class="default-box">
                        <div class="login-icon my-2">
                            <img src="<?php echo $_smarty_tpl->getValue('Path');?>
img/<?php echo $_smarty_tpl->getValue('LogoUrl');?>
?<?php echo $_smarty_tpl->getValue('Version');?>
" alt="<?php echo $_smarty_tpl->getValue('Title');?>
" class="mx-auto d-block w-50">
                        </div>

                        <?php if ($_smarty_tpl->getValue('ShowLoginError')) {?>
                            <div id="loginError" class="alert alert-danger">
                                <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'LoginError'), $_smarty_tpl);?>

                            </div>
                        <?php }?>

                        <?php if ($_smarty_tpl->getValue('ShowUsernamePrompt')) {?>
                            <div class="input-group mb-2">
                                <span class="input-group-text"><i class="bi bi-person-fill"></i></span>
                                <input type="text" required="" class="form-control" id="email" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'EMAIL'), $_smarty_tpl);?>

                                    placeholder="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'UsernameOrEmail'), $_smarty_tpl);?>
" />
                            </div>
                        <?php }?>

                        <?php if ($_smarty_tpl->getValue('ShowPasswordPrompt')) {?>
                            <div class="input-group mb-2">
                                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" required="" id="password" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'PASSWORD'), $_smarty_tpl);?>

                                    class="form-control" value="" placeholder="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Password'), $_smarty_tpl);?>
" />
                            </div>
                        <?php }?>

                        <?php if ($_smarty_tpl->getValue('EnableCaptcha')) {?>
                            <div class="text-center mb-2">
                                <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('control')->handle(array('type'=>"CaptchaControl"), $_smarty_tpl);?>

                            </div>
                        <?php } else { ?>
                            <input type="hidden" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'CAPTCHA'), $_smarty_tpl);?>
 value="" />
                        <?php }?>

                        <?php if ($_smarty_tpl->getValue('ShowUsernamePrompt') && $_smarty_tpl->getValue('ShowPasswordPrompt')) {?>
                            <div class="d-grid mb-2 mt-3">
                                <button type="submit" class="btn btn-primary btn-block" name="<?php echo Actions::LOGIN;?>
"
                                    value="submit"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'LogIn'), $_smarty_tpl);?>
</button>
                                <input type="hidden" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'RESUME'), $_smarty_tpl);?>
 value="<?php echo $_smarty_tpl->getValue('ResumeUrl');?>
" />
                            </div>
                        <?php }?>

                        <div class="clearfix">
                            <?php if ($_smarty_tpl->getValue('ShowUsernamePrompt') && $_smarty_tpl->getValue('ShowPasswordPrompt')) {?>
                                <div class="float-start">
                                    <div class="form-check">
                                        <input class="form-check-input" id="rememberMe" type="checkbox"
                                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'PERSIST_LOGIN'), $_smarty_tpl);?>
>
                                        <label class="form-check-label" for="rememberMe"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'RememberMe'), $_smarty_tpl);?>
</label>
                                    </div>
                                </div>
                            <?php }?>

                            <?php if ($_smarty_tpl->getValue('ShowRegisterLink')) {?>
                                <div class="float-end register">
                                    <span class="fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"FirstTimeUser?"), $_smarty_tpl);?>

                                        <a class="link-primary" href="<?php echo $_smarty_tpl->getValue('RegisterUrl');?>
"
                                            <?php if ((true && ($_smarty_tpl->hasVariable('RegisterUrlNew') && null !== ($_smarty_tpl->getValue('RegisterUrlNew') ?? null)))) {
echo $_smarty_tpl->getValue('RegisterUrlNew');
}?>
                                            title="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Register'), $_smarty_tpl);?>
"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Register'), $_smarty_tpl);?>
</a>
                                    </span>
                                </div>
                            <?php }?>
                        </div>

                        <section class="d-flex justify-content-center flex-wrap gap-2 my-3 social-login">
                            <?php if ($_smarty_tpl->getValue('AllowGoogleLogin')) {?>
                                <a type="button" href="<?php echo $_smarty_tpl->getValue('GoogleUrl');?>
" class="btn btn-outline-primary"><i
                                        class="bi bi-google me-1"></i><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'SignInWith'), $_smarty_tpl);?>
<span class="fw-medium">
                                        Google</span></a>
                            <?php }?>
                            <?php if ($_smarty_tpl->getValue('AllowMicrosoftLogin')) {?>
                                <a type="button" href="<?php echo $_smarty_tpl->getValue('MicrosoftUrl');?>
" class="btn btn-outline-primary"><i
                                        class="bi bi-microsoft me-1"></i><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'SignInWith'), $_smarty_tpl);?>
<span
                                        class="fw-medium"> Microsoft</span></a>
                            <?php }?>
                            <?php if ($_smarty_tpl->getValue('AllowFacebookLogin')) {?>
                                <a type="button" href="<?php echo $_smarty_tpl->getValue('FacebookUrl');?>
" class="btn btn-outline-primary"><i
                                        class="bi bi-facebook me-1"></i><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'SignInWith'), $_smarty_tpl);?>
<span class="fw-medium">
                                        Facebook</span></a>
                            <?php }?>
                            <?php if ($_smarty_tpl->getValue('AllowKeycloakLogin')) {?>
                                <a type="button" href="<?php echo $_smarty_tpl->getValue('KeycloakUrl');?>
"
                                    class="btn btn-outline-primary"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'SignInWith'), $_smarty_tpl);?>
<span class="fw-medium">
                                        Keycloak</span></a>
                            <?php }?>
                            <?php if ($_smarty_tpl->getValue('AllowOauth2Login')) {?>
                                <a type="button" href="<?php echo $_smarty_tpl->getValue('Oauth2Url');?>
"
                                    class="btn btn-outline-primary"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'SignInWith'), $_smarty_tpl);?>
<span class="fw-medium">
                                        <?php echo $_smarty_tpl->getValue('Oauth2Name');?>
</span></a>
                            <?php }?>
                        </section>
                        <?php if ($_smarty_tpl->getValue('facebookError')) {?>
                            <p class="text-center my-3">
                                <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"FacebookLoginErrorMessage"), $_smarty_tpl);?>
 </p>
                        <?php }?>
                    </div>
                </div>
                <div id="login-footer" class="card-footer d-flex align-items-start justify-content-between">
                    <?php if ($_smarty_tpl->getValue('ShowForgotPasswordPrompt')) {?>
                        <div id="forgot-password">
                            <a href="<?php echo $_smarty_tpl->getValue('ForgotPasswordUrl');?>
" <?php if ((true && ($_smarty_tpl->hasVariable('ForgotPasswordUrlNew') && null !== ($_smarty_tpl->getValue('ForgotPasswordUrlNew') ?? null)))) {
echo $_smarty_tpl->getValue('ForgotPasswordUrlNew');
}?>
                                class="link-primary"><span><i class="bi bi-question-circle-fill"></i></span>
                                <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ForgotMyPassword'), $_smarty_tpl);?>
</a>
                        </div>
                    <?php }?>
                    <div id="change-language" class="text-end">
                        <a type="button" class="link-primary" data-bs-toggle="collapse"
                            data-bs-target="#change-language-options"><span><i class="bi bi-globe-americas"></i></span>
                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ChangeLanguage'), $_smarty_tpl);?>

                        </a>
                        <div id="change-language-options" class="collapse">
                            <select <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'LANGUAGE'), $_smarty_tpl);?>
 class="form-select form-select-sm" id="languageDropDown">
                                <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('object_html_options')->handle(array('options'=>$_smarty_tpl->getValue('Languages'),'key'=>'GetLanguageCode','label'=>'GetDisplayName','selected'=>$_smarty_tpl->getValue('SelectedLanguage')), $_smarty_tpl);?>

                            </select>
                        </div>
                    </div>
                </div>
            </div>

        </form>
    </div>
</div>

<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('setfocus')->handle(array('key'=>'EMAIL'), $_smarty_tpl);?>


<?php $_smarty_tpl->renderSubTemplate("file:javascript-includes.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<?php echo '<script'; ?>
 type="text/javascript">
    var url = 'index.php?<?php echo QueryStringKeys::LANGUAGE;?>
=';
    $(document).ready(function() {
        $('#languageDropDown').change(function() {
            window.location.href = url + $(this).val();
        });

        var langCode = '<?php echo strtr((string)$_COOKIE['language'], array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));?>
';

        if (!langCode) {
            langCode = (navigator.language + "").replace("-", "_").toLowerCase();

            var availableLanguages = [<?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('Languages'), 'lang');
$foreach1DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('lang')->value) {
$foreach1DoElse = false;
?>"<?php echo $_smarty_tpl->getValue('lang')->GetLanguageCode();?>
",<?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>];
            if (langCode !== "" && langCode != '<?php echo mb_strtolower((string) $_smarty_tpl->getValue('SelectedLanguage'), 'UTF-8');?>
') {
            if (availableLanguages.indexOf(langCode) !== -1) {
                window.location.href = url + langCode;
            }
        }
    }
    });
<?php echo '</script'; ?>
>
<?php $_smarty_tpl->renderSubTemplate('file:globalfooter.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
