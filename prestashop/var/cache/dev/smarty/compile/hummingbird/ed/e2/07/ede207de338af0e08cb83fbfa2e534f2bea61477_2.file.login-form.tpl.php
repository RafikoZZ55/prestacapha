<?php
/* Smarty version 4.5.5, created on 2026-05-13 04:24:37
  from '/var/www/html/themes/hummingbird/templates/customer/_partials/login-form.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6a043545dc0d49_64304074',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'ede207de338af0e08cb83fbfa2e534f2bea61477' => 
    array (
      0 => '/var/www/html/themes/hummingbird/templates/customer/_partials/login-form.tpl',
      1 => 1770799095,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:_partials/form-errors.tpl' => 1,
  ),
),false)) {
function content_6a043545dc0d49_64304074 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, false);
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_15385963946a043545dbc836_33298945', 'login_form');
?>

<?php }
/* {block 'login_form_errors'} */
class Block_18131889576a043545dbcb70_80086120 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

    <?php $_smarty_tpl->_subTemplateRender('file:_partials/form-errors.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('errors'=>$_smarty_tpl->tpl_vars['errors']->value['']), 0, false);
?>
  <?php
}
}
/* {/block 'login_form_errors'} */
/* {block 'login_form_actionurl'} */
class Block_21200391756a043545dbd686_65431261 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['action']->value), ENT_QUOTES, 'UTF-8');
}
}
/* {/block 'login_form_actionurl'} */
/* {block 'form_field'} */
class Block_12474330916a043545dbebc7_81016970 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

          <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['form_field'][0], array( array('field'=>$_smarty_tpl->tpl_vars['field']->value),$_smarty_tpl ) );?>

        <?php
}
}
/* {/block 'form_field'} */
/* {block 'login_form_fields'} */
class Block_10884151226a043545dbdc39_17504219 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

      <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['formFields']->value, 'field');
$_smarty_tpl->tpl_vars['field']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['field']->value) {
$_smarty_tpl->tpl_vars['field']->do_else = false;
?>
        <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_12474330916a043545dbebc7_81016970', 'form_field', $this->tplIndex);
?>

      <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
    <?php
}
}
/* {/block 'login_form_fields'} */
/* {block 'form_buttons'} */
class Block_3057115376a043545dc0201_24646663 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

          <button id="submit-login" class="btn btn-primary" data-link-action="sign-in" type="submit" data-ps-action="form-validation-submit">
            <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Sign in','d'=>'Shop.Theme.Actions'),$_smarty_tpl ) );?>

          </button>
        <?php
}
}
/* {/block 'form_buttons'} */
/* {block 'login_form_footer'} */
class Block_21461428466a043545dbf870_17830487 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

      <input type="hidden" name="submitLogin" value="1" tabindex="-1">

      <div class="buttons-wrapper buttons-wrapper--split buttons-wrapper--invert-mobile">
        <a class="btn btn-basic" href="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['urls']->value['pages']['password']), ENT_QUOTES, 'UTF-8');?>
" rel="nofollow">
          <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Forgot your password?','d'=>'Shop.Theme.Customeraccount'),$_smarty_tpl ) );?>

        </a>

        <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_3057115376a043545dc0201_24646663', 'form_buttons', $this->tplIndex);
?>

      </div>
    <?php
}
}
/* {/block 'login_form_footer'} */
/* {block 'login_form'} */
class Block_15385963946a043545dbc836_33298945 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'login_form' => 
  array (
    0 => 'Block_15385963946a043545dbc836_33298945',
  ),
  'login_form_errors' => 
  array (
    0 => 'Block_18131889576a043545dbcb70_80086120',
  ),
  'login_form_actionurl' => 
  array (
    0 => 'Block_21200391756a043545dbd686_65431261',
  ),
  'login_form_fields' => 
  array (
    0 => 'Block_10884151226a043545dbdc39_17504219',
  ),
  'form_field' => 
  array (
    0 => 'Block_12474330916a043545dbebc7_81016970',
  ),
  'login_form_footer' => 
  array (
    0 => 'Block_21461428466a043545dbf870_17830487',
  ),
  'form_buttons' => 
  array (
    0 => 'Block_3057115376a043545dc0201_24646663',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

  <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_18131889576a043545dbcb70_80086120', 'login_form_errors', $this->tplIndex);
?>


  <form id="login-form" action="<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_21200391756a043545dbd686_65431261', 'login_form_actionurl', $this->tplIndex);
?>
" method="post" data-ps-action="form-validation">
    <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_10884151226a043545dbdc39_17504219', 'login_form_fields', $this->tplIndex);
?>


    <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_21461428466a043545dbf870_17830487', 'login_form_footer', $this->tplIndex);
?>

  </form>
<?php
}
}
/* {/block 'login_form'} */
}
