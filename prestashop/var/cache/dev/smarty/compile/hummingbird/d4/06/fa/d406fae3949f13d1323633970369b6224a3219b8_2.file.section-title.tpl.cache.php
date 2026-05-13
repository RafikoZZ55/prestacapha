<?php
/* Smarty version 4.5.5, created on 2026-05-13 04:24:35
  from '/var/www/html/themes/hummingbird/templates/components/section-title.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6a043543a820f1_06897281',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'd406fae3949f13d1323633970369b6224a3219b8' => 
    array (
      0 => '/var/www/html/themes/hummingbird/templates/components/section-title.tpl',
      1 => 1770799095,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6a043543a820f1_06897281 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, false);
$_smarty_tpl->compiled->nocache_hash = '11520172506a043543a80fa6_11029471';
$_smarty_tpl->_assignInScope('componentName', 'section-title');?>

<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_12414981116a043543a818c4_84271014', 'section_title');
?>

<?php }
/* {block 'section_title'} */
class Block_12414981116a043543a818c4_84271014 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'section_title' => 
  array (
    0 => 'Block_12414981116a043543a818c4_84271014',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

  <h2 class="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['componentName']->value), ENT_QUOTES, 'UTF-8');?>
"><?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['title']->value), ENT_QUOTES, 'UTF-8');?>
</h2>
<?php
}
}
/* {/block 'section_title'} */
}
