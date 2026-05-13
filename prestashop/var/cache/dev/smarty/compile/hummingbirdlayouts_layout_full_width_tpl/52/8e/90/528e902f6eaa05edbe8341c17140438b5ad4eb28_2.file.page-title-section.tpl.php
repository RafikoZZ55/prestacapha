<?php
/* Smarty version 4.5.5, created on 2026-05-13 04:24:37
  from '/var/www/html/themes/hummingbird/templates/components/page-title-section.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6a043545dba8c2_20823874',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '528e902f6eaa05edbe8341c17140438b5ad4eb28' => 
    array (
      0 => '/var/www/html/themes/hummingbird/templates/components/page-title-section.tpl',
      1 => 1770799095,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
),false)) {
function content_6a043545dba8c2_20823874 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->_loadInheritance();
$_smarty_tpl->inheritance->init($_smarty_tpl, false);
$_smarty_tpl->_assignInScope('componentName', 'page-title-section');?>

<?php 
$_smarty_tpl->inheritance->instanceBlock($_smarty_tpl, 'Block_10197458006a043545dba093_21242618', 'page_title_section');
?>

<?php }
/* {block 'page_title_section'} */
class Block_10197458006a043545dba093_21242618 extends Smarty_Internal_Block
{
public $subBlocks = array (
  'page_title_section' => 
  array (
    0 => 'Block_10197458006a043545dba093_21242618',
  ),
);
public function callBlock(Smarty_Internal_Template $_smarty_tpl) {
?>

  <h1 class="<?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['componentName']->value), ENT_QUOTES, 'UTF-8');?>
"><?php echo htmlspecialchars((string) ($_smarty_tpl->tpl_vars['title']->value), ENT_QUOTES, 'UTF-8');?>
</h1>
<?php
}
}
/* {/block 'page_title_section'} */
}
