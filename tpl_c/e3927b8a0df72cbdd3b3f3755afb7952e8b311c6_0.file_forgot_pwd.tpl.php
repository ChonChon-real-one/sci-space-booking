<?php
/* Smarty version 5.6.0, created on 2025-11-17 18:46:24
  from 'file:forgot_pwd.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691b5f703d9533_95954172',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'e3927b8a0df72cbdd3b3f3755afb7952e8b311c6' => 
    array (
      0 => 'forgot_pwd.tpl',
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
function content_691b5f703d9533_95954172 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl';
$_smarty_tpl->renderSubTemplate('file:globalheader.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>
<div id="forgotbox" class="mx-auto col-md-6 col-12 mt-4">
	<?php if ($_smarty_tpl->getValue('Enabled')) {?>

		<div class="card shadow">
			<div class="card-body text-center">
				<form class="forgot" method="post" action="<?php echo $_SERVER['SCRIPT_NAME'];?>
">
					<div class="forgot_pwdHeader mt-2">
						<h1 class="border-bottom mb-2"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ForgotPassword'), $_smarty_tpl);?>
</h1>
					</div>
					<div>
						<p class="forgot"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'YouWillBeEmailedANewPassword'), $_smarty_tpl);?>
</p>
						<!-- Alert goes here for a nice width same as form -->
						<?php if ($_smarty_tpl->getValue('ShowResetEmailSent')) {?>
							<div class="alert alert-success alert-dismissible fade show" role="alert">
								<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ForgotPasswordEmailSent'), $_smarty_tpl);?>
<br />
								<a class="link-success" href="<?php echo $_smarty_tpl->getValue('Path');
echo Pages::LOGIN;?>
"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"LogIn"), $_smarty_tpl);?>
</a>
								<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
							</div>
						<?php }?>
						<p>
							<label class="forgot fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'EmailAddress'), $_smarty_tpl);?>
<br />
								<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('textbox')->handle(array('name'=>"EMAIL",'class'=>"input",'type'=>"email",'required'=>"required",'size'=>"20",'tabindex'=>"10"), $_smarty_tpl);?>
</label>
						</p>
						<p class="resetpassword">
							<button type="submit" class="btn btn-primary" name="<?php echo Actions::RESET;?>
"
								value="<?php echo Actions::RESET;?>
"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ChangePassword'), $_smarty_tpl);?>
</button>
						</p>
					</div>
				</form>
			</div>
		</div>

		<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('setfocus')->handle(array('key'=>'EMAIL'), $_smarty_tpl);?>

	<?php } else { ?>
		<h2 class="alert alert-danger alert-dismissible fade show text-center error">Disabled</h2>
	<?php }?>
</div>
<?php $_smarty_tpl->renderSubTemplate("file:javascript-includes.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
$_smarty_tpl->renderSubTemplate('file:globalfooter.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
