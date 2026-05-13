<?php
/* Smarty version 4.5.5, created on 2026-05-13 04:24:35
  from '/var/www/html/themes/hummingbird/templates/_partials/copyright.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6a043543d7a6a4_05072318',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'c984c170157210af3973a616d6d49e33d60e57d3' => 
    array (
      0 => '/var/www/html/themes/hummingbird/templates/_partials/copyright.tpl',
      1 => 1770799095,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6a043543d7a6a4_05072318 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, false);
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_13871128586a043543d79300_91478432', 'copyright');
?>

<?php }
/* {block 'copyright_link'} */
class Block_6289702316a043543d79646_12402820 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

      <a href="https://www.prestashop-project.org/" target="_blank" rel="noopener noreferrer nofollow">
        <?php echo call_user_func_array( $_smarty_tpl->smarty->registered_plugins[Smarty::PLUGIN_FUNCTION]['l'][0], array( array('s'=>'%copyright% %year% - Ecommerce software by %prestashop%','sprintf'=>array('%prestashop%'=>'PrestaShop™','%year%'=>call_user_func_array($_smarty_tpl->registered_plugins[ 'modifier' ][ 'date' ][ 0 ], array( 'Y' )),'%copyright%'=>'©'),'d'=>'Shop.Theme.Global'),$_smarty_tpl ) );?>

      </a>
    <?php
}
}
/* {/block 'copyright_link'} */
/* {block 'copyright'} */
class Block_13871128586a043543d79300_91478432 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'copyright' => 
  array (
    0 => 'Block_13871128586a043543d79300_91478432',
  ),
  'copyright_link' => 
  array (
    0 => 'Block_6289702316a043543d79646_12402820',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

  <div class="copyright">
    <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_6289702316a043543d79646_12402820', 'copyright_link', $this->tplIndex);
?>

  </div>
<?php
}
}
/* {/block 'copyright'} */
}
