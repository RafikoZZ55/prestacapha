<?php
/* Smarty version 4.5.5, created on 2026-05-13 04:49:31
  from 'module:ps_customeraccountlinksps_customeraccountlinks.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6a043b1b875da9_11721328',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '42f9461127ce7396a601c2484841253ea5ba658f' => 
    array (
      0 => 'module:ps_customeraccountlinksps_customeraccountlinks.tpl',
      1 => 1770799095,
      2 => 'module',
    ),
  ),
  'cache_lifetime' => 31536000,
),true)) {
function content_6a043b1b875da9_11721328 (Smarty_Internal_Template $_smarty_tpl) {
$_smarty_tpl->smarty->ext->_tplFunction->registerTplFunctions($_smarty_tpl, array (
  'renderLogo' => 
  array (
    'compiled_filepath' => '/var/www/html/var/cache/dev/smarty/compile/hummingbirdlayouts_layout_full_width_tpl/61/83/db/6183db04b0cde32b0f8a645690d38f4b864ce0f3_2.file.helpers.tpl.php',
    'uid' => '6183db04b0cde32b0f8a645690d38f4b864ce0f3',
    'call_name' => 'smarty_template_function_renderLogo_1277122886a043543c51a95_67295032',
  ),
));
?><!-- begin /var/www/html/themes/hummingbird/modules/ps_customeraccountlinks/ps_customeraccountlinks.tpl --><nav
  class="ps-customeraccountlinks footer-block col-md-6 col-lg-3"
  role="navigation"
  aria-labelledby="footer_customeraccount_title">
  <p
    id="footer_customeraccount_title"
    class="footer-block__title footer-block__title--toggle"
  >
    <a href="http://localhost:8080/my-account" rel="nofollow">
      Your account
    </a>
    <button
      class="stretched-link collapsed d-md-none"
      type="button"
      aria-expanded="false"
      aria-controls="footer_customeraccountlinks"
      data-bs-target="#footer_customeraccountlinks"
      data-bs-toggle="collapse"
    >
      <span class="visually-hidden">
        Toggle your account links
      </span>
      <i class="material-icons" aria-hidden="true">&#xE313;</i>
    </button>
  </p>

  <div class="footer-block__content collapse" id="footer_customeraccountlinks">
    <ul class="footer-block__list">
              <li>
          <a href="http://localhost:8080/identity" rel="nofollow">
            Information
          </a>
        </li>

                  <li>
            <a href="http://localhost:8080/address" rel="nofollow">
              Add first address
            </a>
          </li>
        
                  <li>
            <a href="http://localhost:8080/order-history" rel="nofollow">
              Orders
            </a>
          </li>
        
                  <li>
            <a href="http://localhost:8080/credit-slip" rel="nofollow">
              Credit slips
            </a>
          </li>
        
        
        
        

        <li>
          <a class="logout text-danger-on-dark" href="http://localhost:8080/?mylogout=" rel="nofollow">
            Sign out
          </a>
        </li>

          </ul>
  </div>
</nav>
<!-- end /var/www/html/themes/hummingbird/modules/ps_customeraccountlinks/ps_customeraccountlinks.tpl --><?php }
}
