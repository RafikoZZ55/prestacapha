<?php
/* Smarty version 4.5.5, created on 2026-05-13 04:48:31
  from '/var/www/html/themes/hummingbird/templates/customer/_partials/customer-form.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6a043adf422bb0_89035716',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '71bda190de92402829d9b55808fa0c3890e70070' => 
    array (
      0 => '/var/www/html/themes/hummingbird/templates/customer/_partials/customer-form.tpl',
      1 => 1770799095,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:_partials/form-errors.tpl' => 1,
  ),
),false)) {
function content_6a043adf422bb0_89035716 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, false);
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_16997255526a043adf419a15_05223720', 'customer_form');
?>

<?php }
/* {block 'customer_form_errors'} */
class Block_4873100756a043adf419ee6_18016972 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

    <?php $_smarty_tpl->_subTemplateRender('file:_partials/form-errors.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('errors'=>$_smarty_tpl->tpl_vars['errors']->value['']), 0, false);
?>
  <?php
}
}
/* {/block 'customer_form_errors'} */
/* {block 'customer_form_actionurl'} */
class Block_3369734346a043adf41b217_92198603 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['action']->value), ENT_QUOTES, 'UTF-8');
}
}
/* {/block 'customer_form_actionurl'} */
/* {block "form_field"} */
class Block_20550263426a043adf41dc41_86352039 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

          <?php if ($_smarty_tpl->tpl_vars['field']->value['name'] === "new_password" && $_smarty_tpl->tpl_vars['page']->value['page_name'] == "identity") {?>
            <div data-ps-ref="password-field">
              <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['form_field'][0], array( array('field'=>$_smarty_tpl->tpl_vars['field']->value),$_smarty_tpl ) );?>

            </div>
          <?php } elseif ($_smarty_tpl->tpl_vars['field']->value['type'] === "password" && $_smarty_tpl->tpl_vars['page']->value['page_name'] != "identity") {?>
            <div data-ps-ref="password-field">
              <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['form_field'][0], array( array('field'=>$_smarty_tpl->tpl_vars['field']->value),$_smarty_tpl ) );?>

            </div>
          <?php } else { ?>
            <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['form_field'][0], array( array('field'=>$_smarty_tpl->tpl_vars['field']->value),$_smarty_tpl ) );?>

          <?php }?>
        <?php
}
}
/* {/block "form_field"} */
/* {block "form_fields"} */
class Block_2396967176a043adf41ca84_83200666 extends Smarty_Internal_Block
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
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_20550263426a043adf41dc41_86352039', "form_field", $this->tplIndex);
?>

      <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
      <?php echo $_smarty_tpl->tpl_vars['hook_create_account_form']->value;?>

    <?php
}
}
/* {/block "form_fields"} */
/* {block "form_buttons"} */
class Block_8886878106a043adf420f79_03099101 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

        <button class="btn btn-primary form-control-submit" data-link-action="save-customer" type="submit" data-ps-action="form-validation-submit">
        <?php if ((isset($_smarty_tpl->tpl_vars['mode']->value)) && $_smarty_tpl->tpl_vars['mode']->value === "register") {?>
          <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Create account','d'=>'Shop.Theme.Actions'),$_smarty_tpl ) );?>

        <?php } else { ?>
          <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Save','d'=>'Shop.Theme.Actions'),$_smarty_tpl ) );?>

        <?php }?>
        </button>
      <?php
}
}
/* {/block "form_buttons"} */
/* {block 'customer_form_footer'} */
class Block_993527036a043adf420bc7_58689471 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

    <input type="hidden" name="submitCreate" value="1">

    <footer class="buttons-wrapper buttons-wrapper--end">
      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_8886878106a043adf420f79_03099101', "form_buttons", $this->tplIndex);
?>

    </footer>
  <?php
}
}
/* {/block 'customer_form_footer'} */
/* {block 'customer_form'} */
class Block_16997255526a043adf419a15_05223720 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'customer_form' => 
  array (
    0 => 'Block_16997255526a043adf419a15_05223720',
  ),
  'customer_form_errors' => 
  array (
    0 => 'Block_4873100756a043adf419ee6_18016972',
  ),
  'customer_form_actionurl' => 
  array (
    0 => 'Block_3369734346a043adf41b217_92198603',
  ),
  'form_fields' => 
  array (
    0 => 'Block_2396967176a043adf41ca84_83200666',
  ),
  'form_field' => 
  array (
    0 => 'Block_20550263426a043adf41dc41_86352039',
  ),
  'customer_form_footer' => 
  array (
    0 => 'Block_993527036a043adf420bc7_58689471',
  ),
  'form_buttons' => 
  array (
    0 => 'Block_8886878106a043adf420f79_03099101',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

  <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_4873100756a043adf419ee6_18016972', 'customer_form_errors', $this->tplIndex);
?>


<form 
  action="<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_3369734346a043adf41b217_92198603', 'customer_form_actionurl', $this->tplIndex);
?>
" 
  class="js-customer-form" 
  id="customer-form" 
  method="post" 
  data-ps-action="form-validation"
  aria-label="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Your personal information','d'=>'Shop.Theme.Customeraccount'),$_smarty_tpl ) );?>
"
>
  <section>
    <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_2396967176a043adf41ca84_83200666', "form_fields", $this->tplIndex);
?>

  </section>

  <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_993527036a043adf420bc7_58689471', 'customer_form_footer', $this->tplIndex);
?>

</form>
<?php
}
}
/* {/block 'customer_form'} */
}
