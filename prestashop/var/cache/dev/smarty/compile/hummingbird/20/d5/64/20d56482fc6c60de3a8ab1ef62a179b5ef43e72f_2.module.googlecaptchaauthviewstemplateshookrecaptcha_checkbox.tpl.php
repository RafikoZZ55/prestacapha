<?php
/* Smarty version 4.5.5, created on 2026-05-13 04:48:31
  from 'module:googlecaptchaauthviewstemplateshookrecaptcha_checkbox.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6a043adf415bb5_49013096',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '20d56482fc6c60de3a8ab1ef62a179b5ef43e72f' => 
    array (
      0 => 'module:googlecaptchaauthviewstemplateshookrecaptcha_checkbox.tpl',
      1 => 1778660297,
      2 => 'module',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6a043adf415bb5_49013096 (Smarty_Internal_Template $_smarty_tpl) {
?><!-- begin /var/www/html/modules/googlecaptchaauth/views/templates/hook/recaptcha_checkbox.tpl --><div class="googlecaptchaauth-recaptcha">
  <div class="g-recaptcha" data-sitekey="<?php echo htmlspecialchars((string) (call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'escape' ][ 0 ], array( $_smarty_tpl->tpl_vars['gca_site_key']->value,'html','UTF-8' ))), ENT_QUOTES, 'UTF-8');?>
"></div>
</div>
<?php echo '<script'; ?>
 src="https://www.google.com/recaptcha/api.js" async defer><?php echo '</script'; ?>
>
<!-- end /var/www/html/modules/googlecaptchaauth/views/templates/hook/recaptcha_checkbox.tpl --><?php }
}
