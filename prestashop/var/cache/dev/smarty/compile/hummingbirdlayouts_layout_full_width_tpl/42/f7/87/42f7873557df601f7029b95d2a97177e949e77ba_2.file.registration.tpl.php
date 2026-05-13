<?php
/* Smarty version 4.5.5, created on 2026-05-13 04:24:42
  from '/var/www/html/themes/hummingbird/templates/customer/registration.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6a04354aa3d817_86657052',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '42f7873557df601f7029b95d2a97177e949e77ba' => 
    array (
      0 => '/var/www/html/themes/hummingbird/templates/customer/registration.tpl',
      1 => 1770799095,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6a04354aa3d817_86657052 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_166315596a04354aa3a284_91608269', 'container_class');
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_3645719716a04354aa3a9e4_73032862', 'page_title');
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_6238006366a04354aa3b599_35426192', 'page_content');
?>

<?php $_smarty_tpl->inheritance->endChild($_smarty_tpl, 'page.tpl');
}
/* {block 'container_class'} */
class Block_166315596a04354aa3a284_91608269 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'container_class' => 
  array (
    0 => 'Block_166315596a04354aa3a284_91608269',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>
container container--limited-md<?php
}
}
/* {/block 'container_class'} */
/* {block 'page_title'} */
class Block_3645719716a04354aa3a9e4_73032862 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'page_title' => 
  array (
    0 => 'Block_3645719716a04354aa3a9e4_73032862',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

  <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Create an account','d'=>'Shop.Theme.Customeraccount'),$_smarty_tpl ) );?>

<?php
}
}
/* {/block 'page_title'} */
/* {block 'register_form_container'} */
class Block_18919038366a04354aa3b864_43216490 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

    <?php echo $_smarty_tpl->tpl_vars['hook_create_account_top']->value;?>

    <section class="register-form">
      <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['render'][0], array( array('file'=>'customer/_partials/customer-form.tpl','ui'=>$_smarty_tpl->tpl_vars['register_form']->value,'mode'=>'register'),$_smarty_tpl ) );?>

      <hr>
      <p class="register-form__login-prompt"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Already have an account?','d'=>'Shop.Theme.Customeraccount'),$_smarty_tpl ) );?>
 <a href="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['urls']->value['pages']['authentication']), ENT_QUOTES, 'UTF-8');?>
"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Sign in','d'=>'Shop.Theme.Customeraccount'),$_smarty_tpl ) );?>
</a></p>
    </section>
  <?php
}
}
/* {/block 'register_form_container'} */
/* {block 'page_content'} */
class Block_6238006366a04354aa3b599_35426192 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'page_content' => 
  array (
    0 => 'Block_6238006366a04354aa3b599_35426192',
  ),
  'register_form_container' => 
  array (
    0 => 'Block_18919038366a04354aa3b864_43216490',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

  <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_18919038366a04354aa3b864_43216490', 'register_form_container', $this->tplIndex);
?>

<?php
}
}
/* {/block 'page_content'} */
}
