<?php
/* Smarty version 5.6.0, created on 2025-11-17 15:12:34
  from 'file:support-and-credits.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691b2d52ba6cd1_45221926',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '3e2c8cee49114f76b62a7cd40922ee17438d7484' => 
    array (
      0 => 'support-and-credits.tpl',
      1 => 1763388529,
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
function content_691b2d52ba6cd1_45221926 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl';
$_smarty_tpl->renderSubTemplate('file:globalheader.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>
<div id="page-support-and-credits" class="admin-page">

    <div class="col-12 col-sm-8 mx-auto">
        <div class="card shadow">
            <div class="card-body">
                <h1 class="text-center border-bottom">About LibreBooking</h1>

                <h2>Support</h2>

                <p><a class="link-primary" href="https://github.com/LibreBooking/app">LibreBooking Support</a></p>

                <p><a class="link-primary" href="https://discord.gg/4TGThPtmX8">LibreBooking Community discussion channel
                        on Discord</a></p>

                <h2>Credits</h2>

                <p>see <a class="link-primary"
                        href="https://github.com/LibreBooking/app/blob/master/CONTRIBUTORS.md">CONTRIBUTORS.md</a>
                </p>

                <h2>License</h2>

                <p>LibreBooking free and open source, licenced under the GNU GENERAL PUBLIC LICENSE. Please see the
                    included License file for more details.</p>
            </div>
        </div>
    </div>
</div>
<?php $_smarty_tpl->renderSubTemplate("file:javascript-includes.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<?php $_smarty_tpl->renderSubTemplate('file:globalfooter.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}
