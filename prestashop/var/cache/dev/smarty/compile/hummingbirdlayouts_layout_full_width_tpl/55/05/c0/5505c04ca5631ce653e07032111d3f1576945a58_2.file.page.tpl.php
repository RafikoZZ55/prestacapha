<?php
/* Smarty version 4.5.5, created on 2026-05-13 04:24:37
  from '/var/www/html/themes/hummingbird/templates/page.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6a043545d7acf6_44321353',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '5505c04ca5631ce653e07032111d3f1576945a58' => 
    array (
      0 => '/var/www/html/themes/hummingbird/templates/page.tpl',
      1 => 1770799095,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:components/page-title-section.tpl' => 1,
  ),
),false)) {
function content_6a043545d7acf6_44321353 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, true);
?>


<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_4531460666a043545d78180_90605227', 'content');
?>

<?php $_smarty_tpl->inheritance->endChild($_smarty_tpl, $_smarty_tpl->tpl_vars['layout']->value);
}
/* {block 'page_title'} */
class Block_17464688906a043545d78720_64640219 extends Smarty_Internal_Block
{
public $callsChild = 'true';
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

      <div class="page-header">
        <?php ob_start();
$_smarty_tpl->inheritance->callChild($_smarty_tpl, $this);
$_prefixVariable1 = ob_get_clean();
$_smarty_tpl->_subTemplateRender('file:components/page-title-section.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('title'=>$_prefixVariable1), 0, false);
?>
      </div>
    <?php
}
}
/* {/block 'page_title'} */
/* {block 'page_header_container'} */
class Block_11327634326a043545d78482_94092667 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

    <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_17464688906a043545d78720_64640219', 'page_title', $this->tplIndex);
?>

  <?php
}
}
/* {/block 'page_header_container'} */
/* {block 'page_content_top'} */
class Block_10222557106a043545d798e2_56626070 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
}
}
/* {/block 'page_content_top'} */
/* {block 'page_content'} */
class Block_11062107186a043545d79d14_22493653 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
}
}
/* {/block 'page_content'} */
/* {block 'page_content_container'} */
class Block_20762830396a043545d79619_48595281 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

    <section id="content" class="page-content page-content--general">
      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_10222557106a043545d798e2_56626070', 'page_content_top', $this->tplIndex);
?>


      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_11062107186a043545d79d14_22493653', 'page_content', $this->tplIndex);
?>

    </section>
  <?php
}
}
/* {/block 'page_content_container'} */
/* {block 'page_footer'} */
class Block_5201885786a043545d7a5a6_73571406 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
}
}
/* {/block 'page_footer'} */
/* {block 'page_footer_container'} */
class Block_14592758386a043545d7a309_76762460 extends Smarty_Internal_Block
{
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

    <footer class="page-footer">
      <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_5201885786a043545d7a5a6_73571406', 'page_footer', $this->tplIndex);
?>

    </footer>
  <?php
}
}
/* {/block 'page_footer_container'} */
/* {block 'content'} */
class Block_4531460666a043545d78180_90605227 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'content' => 
  array (
    0 => 'Block_4531460666a043545d78180_90605227',
  ),
  'page_header_container' => 
  array (
    0 => 'Block_11327634326a043545d78482_94092667',
  ),
  'page_title' => 
  array (
    0 => 'Block_17464688906a043545d78720_64640219',
  ),
  'page_content_container' => 
  array (
    0 => 'Block_20762830396a043545d79619_48595281',
  ),
  'page_content_top' => 
  array (
    0 => 'Block_10222557106a043545d798e2_56626070',
  ),
  'page_content' => 
  array (
    0 => 'Block_11062107186a043545d79d14_22493653',
  ),
  'page_footer_container' => 
  array (
    0 => 'Block_14592758386a043545d7a309_76762460',
  ),
  'page_footer' => 
  array (
    0 => 'Block_5201885786a043545d7a5a6_73571406',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

  <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_11327634326a043545d78482_94092667', 'page_header_container', $this->tplIndex);
?>


  <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_20762830396a043545d79619_48595281', 'page_content_container', $this->tplIndex);
?>


  <?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_14592758386a043545d7a309_76762460', 'page_footer_container', $this->tplIndex);
?>

<?php
}
}
/* {/block 'content'} */
}
