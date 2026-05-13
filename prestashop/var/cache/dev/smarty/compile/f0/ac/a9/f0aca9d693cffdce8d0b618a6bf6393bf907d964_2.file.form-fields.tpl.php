<?php
/* Smarty version 4.5.5, created on 2026-05-13 04:24:37
  from '/var/www/html/themes/hummingbird/templates/_partials/form-fields.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6a043545dec127_08266610',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'f0aca9d693cffdce8d0b618a6bf6393bf907d964' => 
    array (
      0 => '/var/www/html/themes/hummingbird/templates/_partials/form-fields.tpl',
      1 => 1770799095,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:_partials/form-errors.tpl' => 1,
  ),
),false)) {
function content_6a043545dec127_08266610 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, false);
if ($_smarty_tpl->tpl_vars['field']->value['type'] == 'hidden') {?>

  <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_6307026566a043545dc9395_61182847', 'form_field_item_hidden');
?>


<?php } else { ?>

  <div class="mb-3<?php if (!empty($_smarty_tpl->tpl_vars['field']->value['errors'])) {?> has-error<?php }?>">
    <?php if (($_smarty_tpl->tpl_vars['field']->value['type'] !== 'checkbox')) {?>
      <label class="form-label<?php if ($_smarty_tpl->tpl_vars['field']->value['required']) {?> required<?php }?>" for="field-<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
">
        <?php if ($_smarty_tpl->tpl_vars['field']->value['type'] !== 'checkbox') {?>
          <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['label']), ENT_QUOTES, 'UTF-8');?>

        <?php }?>
      </label>
    <?php }?>

    <?php if ($_smarty_tpl->tpl_vars['field']->value['type'] === 'select') {?>

      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_16070529556a043545dcbe20_64316660', 'form_field_item_select');
?>


    <?php } elseif ($_smarty_tpl->tpl_vars['field']->value['type'] === 'countrySelect') {?>

      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_17967081176a043545dceb72_21672698', 'form_field_item_country');
?>


    <?php } elseif ($_smarty_tpl->tpl_vars['field']->value['type'] === 'radio-buttons') {?>

      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_12406631486a043545dd1378_41843011', 'form_field_item_radio');
?>


    <?php } elseif ($_smarty_tpl->tpl_vars['field']->value['type'] === 'checkbox') {?>

      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_13181226966a043545dd4471_36428685', 'form_field_item_checkbox');
?>


    <?php } elseif ($_smarty_tpl->tpl_vars['field']->value['type'] === 'date') {?>

      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_15675992986a043545dd6679_67797501', 'form_field_item_date');
?>


    <?php } elseif ($_smarty_tpl->tpl_vars['field']->value['type'] === 'birthday') {?>

      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_20530117156a043545dd8e67_72246087', 'form_field_item_birthday');
?>


    <?php } elseif ($_smarty_tpl->tpl_vars['field']->value['type'] === 'password') {?>

      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_1478409546a043545dde5d4_17547449', 'form_field_item_password');
?>


    <?php } elseif ($_smarty_tpl->tpl_vars['field']->value['type'] === 'textarea') {?>

      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_15460278156a043545de1f69_07997815', 'form_field_item_textarea');
?>


    <?php } else { ?>

      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_20974731656a043545de5f91_62553703', 'form_field_item_other');
?>


    <?php }?>

    <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_8632561236a043545dea028_26971005', 'form_field_errors');
?>


    <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_15352899736a043545dea934_64633586', 'form_field_comment');
?>

  </div>
<?php }
}
/* {block 'form_field_item_hidden'} */
class Block_6307026566a043545dc9395_61182847 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'form_field_item_hidden' => 
  array (
    0 => 'Block_6307026566a043545dc9395_61182847',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

    <input type="hidden" name="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
" value="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['value']), ENT_QUOTES, 'UTF-8');?>
">
  <?php
}
}
/* {/block 'form_field_item_hidden'} */
/* {block 'form_field_item_select'} */
class Block_16070529556a043545dcbe20_64316660 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'form_field_item_select' => 
  array (
    0 => 'Block_16070529556a043545dcbe20_64316660',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

        <select class="form-select" name="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
" id="field-<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
" <?php if ($_smarty_tpl->tpl_vars['field']->value['required']) {?>required<?php }?>>
          <option value disabled selected><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'-- please choose --','d'=>'Shop.Forms.Labels'),$_smarty_tpl ) );?>
</option>
          <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['field']->value['availableValues'], 'label', false, 'value');
$_smarty_tpl->tpl_vars['label']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['value']->value => $_smarty_tpl->tpl_vars['label']->value) {
$_smarty_tpl->tpl_vars['label']->do_else = false;
?>
            <option value="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['value']->value), ENT_QUOTES, 'UTF-8');?>
" <?php if ($_smarty_tpl->tpl_vars['value']->value == $_smarty_tpl->tpl_vars['field']->value['value']) {?> selected <?php }?>><?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['label']->value), ENT_QUOTES, 'UTF-8');?>
</option>
          <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
        </select>
      <?php
}
}
/* {/block 'form_field_item_select'} */
/* {block 'form_field_item_country'} */
class Block_17967081176a043545dceb72_21672698 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'form_field_item_country' => 
  array (
    0 => 'Block_17967081176a043545dceb72_21672698',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

        <select
        class="form-select js-country"
        name="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
"
        id="field-<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
"
        <?php if ($_smarty_tpl->tpl_vars['field']->value['required']) {?>required<?php }?>
        >
          <option value disabled selected><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'-- please choose --','d'=>'Shop.Forms.Labels'),$_smarty_tpl ) );?>
</option>
          <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['field']->value['availableValues'], 'label', false, 'value');
$_smarty_tpl->tpl_vars['label']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['value']->value => $_smarty_tpl->tpl_vars['label']->value) {
$_smarty_tpl->tpl_vars['label']->do_else = false;
?>
            <option value="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['value']->value), ENT_QUOTES, 'UTF-8');?>
" <?php if ($_smarty_tpl->tpl_vars['value']->value == $_smarty_tpl->tpl_vars['field']->value['value']) {?> selected <?php }?>><?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['label']->value), ENT_QUOTES, 'UTF-8');?>
</option>
          <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
        </select>
      <?php
}
}
/* {/block 'form_field_item_country'} */
/* {block 'form_field_item_radio'} */
class Block_12406631486a043545dd1378_41843011 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'form_field_item_radio' => 
  array (
    0 => 'Block_12406631486a043545dd1378_41843011',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

        <div aria-labelledby="field-<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
-label">
          <p class="visually-hidden" id="field-<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
-label"><?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['label']), ENT_QUOTES, 'UTF-8');?>
</p>
          <?php
$_from = $_smarty_tpl->smarty->ext->_foreach->init($_smarty_tpl, $_smarty_tpl->tpl_vars['field']->value['availableValues'], 'label', false, 'value');
$_smarty_tpl->tpl_vars['label']->do_else = true;
if ($_from !== null) foreach ($_from as $_smarty_tpl->tpl_vars['value']->value => $_smarty_tpl->tpl_vars['label']->value) {
$_smarty_tpl->tpl_vars['label']->do_else = false;
?>
            <div class="form-check form-check-inline">
              <input
                class="form-check-input"
                type="radio"
                name="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
"
                id="field-<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
_<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['value']->value), ENT_QUOTES, 'UTF-8');?>
"
                value="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['value']->value), ENT_QUOTES, 'UTF-8');?>
"
                <?php if ($_smarty_tpl->tpl_vars['field']->value['required']) {?>required<?php }?>
                <?php if ($_smarty_tpl->tpl_vars['value']->value == $_smarty_tpl->tpl_vars['field']->value['value']) {?> checked <?php }?>
              >
              <label class="form-check-label" for="field-<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
_<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['value']->value), ENT_QUOTES, 'UTF-8');?>
">
                <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['label']->value), ENT_QUOTES, 'UTF-8');?>

              </label>
            </div>
          <?php
}
$_smarty_tpl->smarty->ext->_foreach->restore($_smarty_tpl, 1);?>
        </div>
      <?php
}
}
/* {/block 'form_field_item_radio'} */
/* {block 'form_field_item_checkbox'} */
class Block_13181226966a043545dd4471_36428685 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'form_field_item_checkbox' => 
  array (
    0 => 'Block_13181226966a043545dd4471_36428685',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

        <div class="form-check">
          <input
            class="form-check-input"
            name="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
"
            type="checkbox"
            value="1"
            id="field-<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
"
            value="1" <?php if ($_smarty_tpl->tpl_vars['field']->value['value']) {?>checked="checked"<?php }?>
            <?php if ($_smarty_tpl->tpl_vars['field']->value['required']) {?>required<?php }?>
          >
          <label class="form-check-label<?php if ($_smarty_tpl->tpl_vars['field']->value['required']) {?> required<?php }?>" for="field-<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
">
            <?php echo $_smarty_tpl->tpl_vars['field']->value['label'];?>

          </label>
        </div>
      <?php
}
}
/* {/block 'form_field_item_checkbox'} */
/* {block 'form_field_item_date'} */
class Block_15675992986a043545dd6679_67797501 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'form_field_item_date' => 
  array (
    0 => 'Block_15675992986a043545dd6679_67797501',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

        <input name="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
" class="form-control" type="date" id="field-<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
" value="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['value']), ENT_QUOTES, 'UTF-8');?>
"<?php if ((isset($_smarty_tpl->tpl_vars['field']->value['availableValues']['placeholder']))) {?> placeholder="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['availableValues']['placeholder']), ENT_QUOTES, 'UTF-8');?>
" aria-label="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['availableValues']['placeholder']), ENT_QUOTES, 'UTF-8');?>
"<?php }?>>
        <?php if ((isset($_smarty_tpl->tpl_vars['field']->value['availableValues']['comment']))) {?>
          <span class="form-text">
            <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['availableValues']['comment']), ENT_QUOTES, 'UTF-8');?>

          </span>
        <?php }?>
      <?php
}
}
/* {/block 'form_field_item_date'} */
/* {block 'form_field_item_birthday'} */
class Block_20530117156a043545dd8e67_72246087 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'form_field_item_birthday' => 
  array (
    0 => 'Block_20530117156a043545dd8e67_72246087',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_checkPlugins(array(0=>array('file'=>'/var/www/html/vendor/smarty/smarty/libs/plugins/function.html_select_date.php','function'=>'smarty_function_html_select_date',),));
?>

        <div class="js-parent-focus">
          <?php ob_start();
echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['value']), ENT_QUOTES, 'UTF-8');
$_prefixVariable2 = ob_get_clean();
ob_start();
echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');
$_prefixVariable3 = ob_get_clean();
ob_start();
echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'-- day --','d'=>'Shop.Forms.Labels'),$_smarty_tpl ) );
$_prefixVariable4 = ob_get_clean();
ob_start();
echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'-- month --','d'=>'Shop.Forms.Labels'),$_smarty_tpl ) );
$_prefixVariable5 = ob_get_clean();
ob_start();
echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'-- year --','d'=>'Shop.Forms.Labels'),$_smarty_tpl ) );
$_prefixVariable6 = ob_get_clean();
ob_start();
echo htmlspecialchars((string) (call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'date' ][ 0 ], array( 'Y' ))), ENT_QUOTES, 'UTF-8');
$_prefixVariable7 = ob_get_clean();
ob_start();
echo htmlspecialchars((string) (call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'date' ][ 0 ], array( 'Y' ))), ENT_QUOTES, 'UTF-8');
$_prefixVariable8 = ob_get_clean();
echo smarty_function_html_select_date(array('field_order'=>'DMY','time'=>$_prefixVariable2,'field_array'=>$_prefixVariable3,'prefix'=>false,'reverse_years'=>true,'field_separator'=>'<br>','day_extra'=>'class="form-select"','month_extra'=>'class="form-select"','year_extra'=>'class="form-select"','day_empty'=>$_prefixVariable4,'month_empty'=>$_prefixVariable5,'year_empty'=>$_prefixVariable6,'start_year'=>$_prefixVariable7-100,'end_year'=>$_prefixVariable8),$_smarty_tpl);?>

        </div>
      <?php
}
}
/* {/block 'form_field_item_birthday'} */
/* {block 'form_field_item_password'} */
class Block_1478409546a043545dde5d4_17547449 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'form_field_item_password' => 
  array (
    0 => 'Block_1478409546a043545dde5d4_17547449',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>


        <div class="input-group password-field">
          <input
            class="form-control"
            name="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
"
            id="field-<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
"
            type="password"
            <?php if ($_smarty_tpl->tpl_vars['field']->value['autocomplete']) {?>autocomplete="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['autocomplete']), ENT_QUOTES, 'UTF-8');?>
"<?php }?>
            value=""
            minlength="<?php echo htmlspecialchars((string) ((($tmp = $_smarty_tpl->tpl_vars['configuration']->value['password_policy']['minimum_length'] ?? null)===null||$tmp==='' ? 8 ?? null : $tmp)), ENT_QUOTES, 'UTF-8');?>
"
            maxlength="<?php echo htmlspecialchars((string) ((($tmp = $_smarty_tpl->tpl_vars['configuration']->value['password_policy']['maximum_length'] ?? null)===null||$tmp==='' ? 72 ?? null : $tmp)), ENT_QUOTES, 'UTF-8');?>
"
            data-minscore="<?php echo htmlspecialchars((string) ((($tmp = $_smarty_tpl->tpl_vars['configuration']->value['password_policy']['minimum_score'] ?? null)===null||$tmp==='' ? 3 ?? null : $tmp)), ENT_QUOTES, 'UTF-8');?>
"
            data-bs-placement="top"
            data-bs-trigger="manual"
            data-ps-ref="password-policy-input"
            spellcheck="false"
            <?php if ($_smarty_tpl->tpl_vars['field']->value['required']) {?>required<?php }?>
          >

          <button
            class="btn btn-primary"
            type="button"
            data-ps-action="toggle-password"
            data-text-show="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Show password','d'=>'Shop.Theme.Actions'),$_smarty_tpl ) );?>
"
            data-text-hide="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Hide password','d'=>'Shop.Theme.Actions'),$_smarty_tpl ) );?>
"
            aria-label="<?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Show password','d'=>'Shop.Theme.Actions'),$_smarty_tpl ) );?>
"
            aria-controls="field-<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
"
            aria-live="polite"
          >
            <i class="material-icons" aria-hidden="true">&#xE8F4;</i>
          </button>
        </div>

        <div data-ps-target="password-feedback-target"></div>
      <?php
}
}
/* {/block 'form_field_item_password'} */
/* {block 'form_field_item_textarea'} */
class Block_15460278156a043545de1f69_07997815 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'form_field_item_textarea' => 
  array (
    0 => 'Block_15460278156a043545de1f69_07997815',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

        <textarea
          id="field-<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
"
          class="form-control"
          name="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
"
          <?php if ((isset($_smarty_tpl->tpl_vars['field']->value['availableValues']['placeholder']))) {?>placeholder="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['availableValues']['placeholder']), ENT_QUOTES, 'UTF-8');?>
"<?php }?>
          <?php if ($_smarty_tpl->tpl_vars['field']->value['maxLength']) {?>maxlength="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['maxLength']), ENT_QUOTES, 'UTF-8');?>
"<?php }?>
          <?php if ($_smarty_tpl->tpl_vars['field']->value['required']) {?>required<?php }?>
          <?php if ((isset($_smarty_tpl->tpl_vars['field']->value['availableValues']['rows']))) {?>rows="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['availableValues']['rows']), ENT_QUOTES, 'UTF-8');?>
"<?php }?>
          <?php if ((isset($_smarty_tpl->tpl_vars['field']->value['availableValues']['cols']))) {?>cols="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['availableValues']['cols']), ENT_QUOTES, 'UTF-8');?>
"<?php }?>
        ><?php echo htmlspecialchars((string) ((($tmp = $_smarty_tpl->tpl_vars['field']->value['value'] ?? null)===null||$tmp==='' ? '' ?? null : $tmp)), ENT_QUOTES, 'UTF-8');?>
</textarea>
        <?php if ((isset($_smarty_tpl->tpl_vars['field']->value['availableValues']['comment']))) {?>
          <span class="form-text">
            <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['availableValues']['comment']), ENT_QUOTES, 'UTF-8');?>

          </span>
        <?php }?>
      <?php
}
}
/* {/block 'form_field_item_textarea'} */
/* {block 'form_field_item_other'} */
class Block_20974731656a043545de5f91_62553703 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'form_field_item_other' => 
  array (
    0 => 'Block_20974731656a043545de5f91_62553703',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

        <input
          class="form-control"
          name="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
"
          id="field-<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['name']), ENT_QUOTES, 'UTF-8');?>
"
          type="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['type']), ENT_QUOTES, 'UTF-8');?>
"
          value="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['value']), ENT_QUOTES, 'UTF-8');?>
"
          <?php if ($_smarty_tpl->tpl_vars['field']->value['autocomplete']) {?>autocomplete="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['autocomplete']), ENT_QUOTES, 'UTF-8');?>
"<?php }?>
          <?php if ((isset($_smarty_tpl->tpl_vars['field']->value['availableValues']['placeholder']))) {?>placeholder="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['availableValues']['placeholder']), ENT_QUOTES, 'UTF-8');?>
"<?php }?>
          <?php if ($_smarty_tpl->tpl_vars['field']->value['maxLength']) {?>maxlength="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['maxLength']), ENT_QUOTES, 'UTF-8');?>
"<?php }?>
          <?php if (!empty($_smarty_tpl->tpl_vars['field']->value['minLength'])) {?>minlength="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['minLength']), ENT_QUOTES, 'UTF-8');?>
"<?php }?>
          aria-label="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['label']), ENT_QUOTES, 'UTF-8');?>
"
          <?php if ($_smarty_tpl->tpl_vars['field']->value['required']) {?>required<?php }?>
        >
        <?php if ((isset($_smarty_tpl->tpl_vars['field']->value['availableValues']['comment']))) {?>
          <span class="form-text">
            <?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['field']->value['availableValues']['comment']), ENT_QUOTES, 'UTF-8');?>

          </span>
        <?php }?>
      <?php
}
}
/* {/block 'form_field_item_other'} */
/* {block 'form_field_errors'} */
class Block_8632561236a043545dea028_26971005 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'form_field_errors' => 
  array (
    0 => 'Block_8632561236a043545dea028_26971005',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

      <?php $_smarty_tpl->_subTemplateRender('file:_partials/form-errors.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('errors'=>$_smarty_tpl->tpl_vars['field']->value['errors']), 0, false);
?>
    <?php
}
}
/* {/block 'form_field_errors'} */
/* {block 'form_field_comment'} */
class Block_15352899736a043545dea934_64633586 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'form_field_comment' => 
  array (
    0 => 'Block_15352899736a043545dea934_64633586',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

      <?php if ((!$_smarty_tpl->tpl_vars['field']->value['required'] && !in_array($_smarty_tpl->tpl_vars['field']->value['type'],array('radio-buttons','checkbox')))) {?>
        <div class="form-text"><?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'Optional','d'=>'Shop.Forms.Labels'),$_smarty_tpl ) );?>
</div>
      <?php }?>
    <?php
}
}
/* {/block 'form_field_comment'} */
}
