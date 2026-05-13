<?php
/* Smarty version 4.5.5, created on 2026-05-13 04:24:35
  from 'module:ps_newproductsviewstemplateshookps_newproducts.tpl' */

/* @var Smarty_Internal_Template $_smarty_tpl */
if ($_smarty_tpl->_decodeProperties($_smarty_tpl, array (
  'version' => '4.5.5',
  'unifunc' => 'content_6a043543bc8008_93645836',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '4a8df44403a47041b050fac755e17268c2a7c3e7' => 
    array (
      0 => 'module:ps_newproductsviewstemplateshookps_newproducts.tpl',
      1 => 1770799095,
      2 => 'module',
    ),
    '1ca531355e2dd50b41b1bbf8ee9932552eec636c' => 
    array (
      0 => '/var/www/html/themes/hummingbird/templates/components/module-products.tpl',
      1 => 1770799095,
      2 => 'file',
    ),
    'd406fae3949f13d1323633970369b6224a3219b8' => 
    array (
      0 => '/var/www/html/themes/hummingbird/templates/components/section-title.tpl',
      1 => 1770799095,
      2 => 'file',
    ),
    '479484f03757e9bc99ab986acb6b6d71172fc289' => 
    array (
      0 => '/var/www/html/themes/hummingbird/templates/catalog/_partials/productlist.tpl',
      1 => 1770799095,
      2 => 'file',
    ),
    '98437dc18b083b5462418d39da99c609f2c47346' => 
    array (
      0 => '/var/www/html/themes/hummingbird/templates/catalog/_partials/miniatures/product.tpl',
      1 => 1770799095,
      2 => 'file',
    ),
    '2c9b6a5b423d8795aa110426efd423a8b892a0bb' => 
    array (
      0 => '/var/www/html/themes/hummingbird/templates/catalog/_partials/product-flags.tpl',
      1 => 1770799095,
      2 => 'file',
    ),
    '6593c4630040ff8ec448dfc05e5595c438067f6a' => 
    array (
      0 => '/var/www/html/themes/hummingbird/templates/catalog/_partials/miniatures/product-image.tpl',
      1 => 1770799095,
      2 => 'file',
    ),
    '77b9fe5c2cb3c9fbd9b72165285ea1cbb456c748' => 
    array (
      0 => '/var/www/html/themes/hummingbird/templates/catalog/_partials/miniatures/product-quickview.tpl',
      1 => 1770799095,
      2 => 'file',
    ),
  ),
  'cache_lifetime' => 31536000,
),true)) {
function content_6a043543bc8008_93645836 (Smarty_Internal_Template $_smarty_tpl) {
?>
  
      

  <section class="ps-newproducts">
    <div class="module-products container">
      
  

  <h2 class="section-title">Latest arrivals</h2>


      
      
                  <div class="module-products__list">
            
<div class="products">
      

  <article
    class="product-miniature js-product-miniature"
    data-id-product="19"
    data-id-product-attribute="0"
  >
    <div class="product-miniature__inner">
      
        <div class="product-miniature__top">
            
    <ul class="product-flags js-product-flags">
              <li class="badge new">New</li>
          </ul>
  

          
  <div class="product-miniature__image-container thumbnail-container">
    <a href="http://localhost:8080/19-customizable-mug.html" class="product-miniature__image-link outline outline--rounded">
              <picture>
          
          
          <img
            class="product-miniature__image"
            srcset="
              http://localhost:8080/22-default_sm/customizable-mug.jpg 216w,
              http://localhost:8080/22-default_md/customizable-mug.jpg 261w,
              http://localhost:8080/22-default_lg/customizable-mug.jpg 336w"
            sizes="(min-width: 992px) 25vw, (min-width: 360px) 50vw, 100vw"
            src="http://localhost:8080/22-default_md/customizable-mug.jpg"
            width="261"
            height="261"
            loading="lazy"
            alt="Customizable mug"
            title="Customizable mug"
            data-full-size-image-url="http://localhost:8080/22-home_default/customizable-mug.jpg"
          >
        </picture>
          </a>
  </div>


          
  <button class="product-miniature__quickview-button btn btn-tertiary btn-square-icon outline js-quickview"
    data-ps-action="open-quickview"
    data-ps-ref="quickview-button"
    aria-label="Quick view Customizable mug">
    <i class="material-icons" aria-hidden="true">&#xE417;</i>
    Quick view
  </button>



  <button class="product-miniature__quickview-touch btn btn-tertiary btn-square-icon js-quickview"
    data-ps-action="open-quickview"
    aria-label="Quick view Customizable mug">
    <i class="material-icons">&#xE417;</i>
  </button>

        </div>
      

      
        <div class="product-miniature__bottom">
          <div class="product-miniature__infos">
            
              <a class="product-miniature__title" href="http://localhost:8080/19-customizable-mug.html" aria-label="View product Customizable mug">Customizable mug</a>
            

            
                          

                          <div class="product-miniature__prices">
                
                  

                  <div class="product-miniature__price" aria-label="Price">
                                                              $13.90
                                      </div>

                  

                  
                

                
                                      <div class="product-miniature__discount-price">
                                          </div>
                                  
              </div>
            
            
              
<!-- begin module:productcomments/views/templates/hook/product-list-reviews.tpl -->
<!-- begin /var/www/html/themes/hummingbird/modules/productcomments/views/templates/hook/product-list-reviews.tpl -->
<div class="product-list-review" data-ps-ref="product-list-review" data-id="19" data-url="http://localhost:8080/module/productcomments/CommentGrade">
  <div class="grade-stars small-stars" data-ps-ref="grade-stars"></div>
  <div class="product-list-comments-number" data-ps-ref="product-list-comments-number">
    <span class="visually-hidden">
      Rated <span data-ps-ref="grade-value"></span> out of 5 stars based on 
    </span>
    <span data-ps-ref="number-value"></span> review(s)
  </div>
</div>
<!-- end /var/www/html/themes/hummingbird/modules/productcomments/views/templates/hook/product-list-reviews.tpl -->
<!-- end module:productcomments/views/templates/hook/product-list-reviews.tpl -->

            
          </div>

          <div class="product-miniature__actions">
                          <a href="http://localhost:8080/19-customizable-mug.html" class="product-miniature__details btn btn-outline-primary" aria-label="View product Customizable mug">
                See details
              </a>
                      </div>
        </div>
      
    </div>
  </article>

      

  <article
    class="product-miniature js-product-miniature"
    data-id-product="18"
    data-id-product-attribute="36"
  >
    <div class="product-miniature__inner">
      
        <div class="product-miniature__top">
            
    <ul class="product-flags js-product-flags">
              <li class="badge new">New</li>
          </ul>
  

          
  <div class="product-miniature__image-container thumbnail-container">
    <a href="http://localhost:8080/18-36-hummingbird-notebook.html#/22-paper_type-ruled" class="product-miniature__image-link outline outline--rounded">
              <picture>
          
          
          <img
            class="product-miniature__image"
            srcset="
              http://localhost:8080/20-default_sm/hummingbird-notebook.jpg 216w,
              http://localhost:8080/20-default_md/hummingbird-notebook.jpg 261w,
              http://localhost:8080/20-default_lg/hummingbird-notebook.jpg 336w"
            sizes="(min-width: 992px) 25vw, (min-width: 360px) 50vw, 100vw"
            src="http://localhost:8080/20-default_md/hummingbird-notebook.jpg"
            width="261"
            height="261"
            loading="lazy"
            alt="Mountain fox notebook"
            title="Mountain fox notebook"
            data-full-size-image-url="http://localhost:8080/20-home_default/hummingbird-notebook.jpg"
          >
        </picture>
          </a>
  </div>


          
  <button class="product-miniature__quickview-button btn btn-tertiary btn-square-icon outline js-quickview"
    data-ps-action="open-quickview"
    data-ps-ref="quickview-button"
    aria-label="Quick view Hummingbird notebook">
    <i class="material-icons" aria-hidden="true">&#xE417;</i>
    Quick view
  </button>



  <button class="product-miniature__quickview-touch btn btn-tertiary btn-square-icon js-quickview"
    data-ps-action="open-quickview"
    aria-label="Quick view Hummingbird notebook">
    <i class="material-icons">&#xE417;</i>
  </button>

        </div>
      

      
        <div class="product-miniature__bottom">
          <div class="product-miniature__infos">
            
              <a class="product-miniature__title" href="http://localhost:8080/18-36-hummingbird-notebook.html#/22-paper_type-ruled" aria-label="View product Hummingbird notebook">Hummingbird notebook</a>
            

            
                          

                          <div class="product-miniature__prices">
                
                  

                  <div class="product-miniature__price" aria-label="Price">
                                                              $12.90
                                      </div>

                  

                  
                

                
                                      <div class="product-miniature__discount-price">
                                          </div>
                                  
              </div>
            
            
              
<!-- begin module:productcomments/views/templates/hook/product-list-reviews.tpl -->
<!-- begin /var/www/html/themes/hummingbird/modules/productcomments/views/templates/hook/product-list-reviews.tpl -->
<div class="product-list-review" data-ps-ref="product-list-review" data-id="18" data-url="http://localhost:8080/module/productcomments/CommentGrade">
  <div class="grade-stars small-stars" data-ps-ref="grade-stars"></div>
  <div class="product-list-comments-number" data-ps-ref="product-list-comments-number">
    <span class="visually-hidden">
      Rated <span data-ps-ref="grade-value"></span> out of 5 stars based on 
    </span>
    <span data-ps-ref="number-value"></span> review(s)
  </div>
</div>
<!-- end /var/www/html/themes/hummingbird/modules/productcomments/views/templates/hook/product-list-reviews.tpl -->
<!-- end module:productcomments/views/templates/hook/product-list-reviews.tpl -->

            
          </div>

          <div class="product-miniature__actions">
                          <form class="product-miniature__form" action="http://localhost:8080/cart" method="post">
                <input type="hidden" value="18" name="id_product">
                <input type="hidden" name="token" value="ba4474784b1a0a7f81792bf01d232e4d">

                <div class="quantity-button js-quantity-button">
                  

    
<div class="quantity-button__group input-group">
  <button aria-label="Decrease quantity of Hummingbird notebook" class="btn decrement btn-square-icon js-decrement-button" type="button" id="decrement_button_18">
    <i class="material-icons" aria-hidden="true">&#xE15B;</i>
    <i class="material-icons confirmation d-none">&#xE5CD;</i>
    <div class="spinner-border spinner-border-sm align-middle d-none" role="status"></div>
  </button>

  <input
          id="quantity_wanted_18"
          value="1"
          min="1"
            class="form-control"    name="qty"    aria-label="Change quantity of Hummingbird notebook"    type="text"    inputmode="numeric"    pattern="[0-9]+"          >

  <button aria-label="Increase quantity of Hummingbird notebook" class="btn increment btn-square-icon js-increment-button" type="button" id="increment_button_18">
    <i class="material-icons" aria-hidden="true">&#xE145;</i>
    <i class="material-icons confirmation d-none">&#xE5CA;</i>
    <div class="spinner-border spinner-border-sm align-middle d-none" role="status"></div>
  </button>
</div>
                </div>

                <button 
                  data-button-action="add-to-cart" 
                  class="product-miniature__add btn btn-primary btn-square-icon"
                  aria-label="Add to cart Hummingbird notebook"
                  title="Add to cart Hummingbird notebook"
                  data-ps-ref="add-to-cart"
                >
                  <i class="material-icons" aria-hidden="true">&#xe854;</i>
                  <span class="product-miniature__add-text">Add to cart</span>
                </button>
              </form>
                      </div>
        </div>
      
    </div>
  </article>

      

  <article
    class="product-miniature js-product-miniature"
    data-id-product="17"
    data-id-product-attribute="32"
  >
    <div class="product-miniature__inner">
      
        <div class="product-miniature__top">
            
    <ul class="product-flags js-product-flags">
              <li class="badge new">New</li>
          </ul>
  

          
  <div class="product-miniature__image-container thumbnail-container">
    <a href="http://localhost:8080/17-32-brown-bear-notebook.html#/22-paper_type-ruled" class="product-miniature__image-link outline outline--rounded">
              <picture>
          
          
          <img
            class="product-miniature__image"
            srcset="
              http://localhost:8080/19-default_sm/brown-bear-notebook.jpg 216w,
              http://localhost:8080/19-default_md/brown-bear-notebook.jpg 261w,
              http://localhost:8080/19-default_lg/brown-bear-notebook.jpg 336w"
            sizes="(min-width: 992px) 25vw, (min-width: 360px) 50vw, 100vw"
            src="http://localhost:8080/19-default_md/brown-bear-notebook.jpg"
            width="261"
            height="261"
            loading="lazy"
            alt="Mountain fox notebook"
            title="Mountain fox notebook"
            data-full-size-image-url="http://localhost:8080/19-home_default/brown-bear-notebook.jpg"
          >
        </picture>
          </a>
  </div>


          
  <button class="product-miniature__quickview-button btn btn-tertiary btn-square-icon outline js-quickview"
    data-ps-action="open-quickview"
    data-ps-ref="quickview-button"
    aria-label="Quick view Brown bear notebook">
    <i class="material-icons" aria-hidden="true">&#xE417;</i>
    Quick view
  </button>



  <button class="product-miniature__quickview-touch btn btn-tertiary btn-square-icon js-quickview"
    data-ps-action="open-quickview"
    aria-label="Quick view Brown bear notebook">
    <i class="material-icons">&#xE417;</i>
  </button>

        </div>
      

      
        <div class="product-miniature__bottom">
          <div class="product-miniature__infos">
            
              <a class="product-miniature__title" href="http://localhost:8080/17-32-brown-bear-notebook.html#/22-paper_type-ruled" aria-label="View product Brown bear notebook">Brown bear notebook</a>
            

            
                          

                          <div class="product-miniature__prices">
                
                  

                  <div class="product-miniature__price" aria-label="Price">
                                                              $12.90
                                      </div>

                  

                  
                

                
                                      <div class="product-miniature__discount-price">
                                          </div>
                                  
              </div>
            
            
              
<!-- begin module:productcomments/views/templates/hook/product-list-reviews.tpl -->
<!-- begin /var/www/html/themes/hummingbird/modules/productcomments/views/templates/hook/product-list-reviews.tpl -->
<div class="product-list-review" data-ps-ref="product-list-review" data-id="17" data-url="http://localhost:8080/module/productcomments/CommentGrade">
  <div class="grade-stars small-stars" data-ps-ref="grade-stars"></div>
  <div class="product-list-comments-number" data-ps-ref="product-list-comments-number">
    <span class="visually-hidden">
      Rated <span data-ps-ref="grade-value"></span> out of 5 stars based on 
    </span>
    <span data-ps-ref="number-value"></span> review(s)
  </div>
</div>
<!-- end /var/www/html/themes/hummingbird/modules/productcomments/views/templates/hook/product-list-reviews.tpl -->
<!-- end module:productcomments/views/templates/hook/product-list-reviews.tpl -->

            
          </div>

          <div class="product-miniature__actions">
                          <form class="product-miniature__form" action="http://localhost:8080/cart" method="post">
                <input type="hidden" value="17" name="id_product">
                <input type="hidden" name="token" value="ba4474784b1a0a7f81792bf01d232e4d">

                <div class="quantity-button js-quantity-button">
                  

    
<div class="quantity-button__group input-group">
  <button aria-label="Decrease quantity of Brown bear notebook" class="btn decrement btn-square-icon js-decrement-button" type="button" id="decrement_button_17">
    <i class="material-icons" aria-hidden="true">&#xE15B;</i>
    <i class="material-icons confirmation d-none">&#xE5CD;</i>
    <div class="spinner-border spinner-border-sm align-middle d-none" role="status"></div>
  </button>

  <input
          id="quantity_wanted_17"
          value="1"
          min="1"
            class="form-control"    name="qty"    aria-label="Change quantity of Brown bear notebook"    type="text"    inputmode="numeric"    pattern="[0-9]+"          >

  <button aria-label="Increase quantity of Brown bear notebook" class="btn increment btn-square-icon js-increment-button" type="button" id="increment_button_17">
    <i class="material-icons" aria-hidden="true">&#xE145;</i>
    <i class="material-icons confirmation d-none">&#xE5CA;</i>
    <div class="spinner-border spinner-border-sm align-middle d-none" role="status"></div>
  </button>
</div>
                </div>

                <button 
                  data-button-action="add-to-cart" 
                  class="product-miniature__add btn btn-primary btn-square-icon"
                  aria-label="Add to cart Brown bear notebook"
                  title="Add to cart Brown bear notebook"
                  data-ps-ref="add-to-cart"
                >
                  <i class="material-icons" aria-hidden="true">&#xe854;</i>
                  <span class="product-miniature__add-text">Add to cart</span>
                </button>
              </form>
                      </div>
        </div>
      
    </div>
  </article>

      

  <article
    class="product-miniature js-product-miniature"
    data-id-product="16"
    data-id-product-attribute="28"
  >
    <div class="product-miniature__inner">
      
        <div class="product-miniature__top">
            
    <ul class="product-flags js-product-flags">
              <li class="badge new">New</li>
          </ul>
  

          
  <div class="product-miniature__image-container thumbnail-container">
    <a href="http://localhost:8080/16-28-mountain-fox-notebook.html#/22-paper_type-ruled" class="product-miniature__image-link outline outline--rounded">
              <picture>
          
          
          <img
            class="product-miniature__image"
            srcset="
              http://localhost:8080/18-default_sm/mountain-fox-notebook.jpg 216w,
              http://localhost:8080/18-default_md/mountain-fox-notebook.jpg 261w,
              http://localhost:8080/18-default_lg/mountain-fox-notebook.jpg 336w"
            sizes="(min-width: 992px) 25vw, (min-width: 360px) 50vw, 100vw"
            src="http://localhost:8080/18-default_md/mountain-fox-notebook.jpg"
            width="261"
            height="261"
            loading="lazy"
            alt="Mountain fox notebook"
            title="Mountain fox notebook"
            data-full-size-image-url="http://localhost:8080/18-home_default/mountain-fox-notebook.jpg"
          >
        </picture>
          </a>
  </div>


          
  <button class="product-miniature__quickview-button btn btn-tertiary btn-square-icon outline js-quickview"
    data-ps-action="open-quickview"
    data-ps-ref="quickview-button"
    aria-label="Quick view Mountain fox notebook">
    <i class="material-icons" aria-hidden="true">&#xE417;</i>
    Quick view
  </button>



  <button class="product-miniature__quickview-touch btn btn-tertiary btn-square-icon js-quickview"
    data-ps-action="open-quickview"
    aria-label="Quick view Mountain fox notebook">
    <i class="material-icons">&#xE417;</i>
  </button>

        </div>
      

      
        <div class="product-miniature__bottom">
          <div class="product-miniature__infos">
            
              <a class="product-miniature__title" href="http://localhost:8080/16-28-mountain-fox-notebook.html#/22-paper_type-ruled" aria-label="View product Mountain fox notebook">Mountain fox notebook</a>
            

            
                          

                          <div class="product-miniature__prices">
                
                  

                  <div class="product-miniature__price" aria-label="Price">
                                                              $12.90
                                      </div>

                  

                  
                

                
                                      <div class="product-miniature__discount-price">
                                          </div>
                                  
              </div>
            
            
              
<!-- begin module:productcomments/views/templates/hook/product-list-reviews.tpl -->
<!-- begin /var/www/html/themes/hummingbird/modules/productcomments/views/templates/hook/product-list-reviews.tpl -->
<div class="product-list-review" data-ps-ref="product-list-review" data-id="16" data-url="http://localhost:8080/module/productcomments/CommentGrade">
  <div class="grade-stars small-stars" data-ps-ref="grade-stars"></div>
  <div class="product-list-comments-number" data-ps-ref="product-list-comments-number">
    <span class="visually-hidden">
      Rated <span data-ps-ref="grade-value"></span> out of 5 stars based on 
    </span>
    <span data-ps-ref="number-value"></span> review(s)
  </div>
</div>
<!-- end /var/www/html/themes/hummingbird/modules/productcomments/views/templates/hook/product-list-reviews.tpl -->
<!-- end module:productcomments/views/templates/hook/product-list-reviews.tpl -->

            
          </div>

          <div class="product-miniature__actions">
                          <form class="product-miniature__form" action="http://localhost:8080/cart" method="post">
                <input type="hidden" value="16" name="id_product">
                <input type="hidden" name="token" value="ba4474784b1a0a7f81792bf01d232e4d">

                <div class="quantity-button js-quantity-button">
                  

    
<div class="quantity-button__group input-group">
  <button aria-label="Decrease quantity of Mountain fox notebook" class="btn decrement btn-square-icon js-decrement-button" type="button" id="decrement_button_16">
    <i class="material-icons" aria-hidden="true">&#xE15B;</i>
    <i class="material-icons confirmation d-none">&#xE5CD;</i>
    <div class="spinner-border spinner-border-sm align-middle d-none" role="status"></div>
  </button>

  <input
          id="quantity_wanted_16"
          value="1"
          min="1"
            class="form-control"    name="qty"    aria-label="Change quantity of Mountain fox notebook"    type="text"    inputmode="numeric"    pattern="[0-9]+"          >

  <button aria-label="Increase quantity of Mountain fox notebook" class="btn increment btn-square-icon js-increment-button" type="button" id="increment_button_16">
    <i class="material-icons" aria-hidden="true">&#xE145;</i>
    <i class="material-icons confirmation d-none">&#xE5CA;</i>
    <div class="spinner-border spinner-border-sm align-middle d-none" role="status"></div>
  </button>
</div>
                </div>

                <button 
                  data-button-action="add-to-cart" 
                  class="product-miniature__add btn btn-primary btn-square-icon"
                  aria-label="Add to cart Mountain fox notebook"
                  title="Add to cart Mountain fox notebook"
                  data-ps-ref="add-to-cart"
                >
                  <i class="material-icons" aria-hidden="true">&#xe854;</i>
                  <span class="product-miniature__add-text">Add to cart</span>
                </button>
              </form>
                      </div>
        </div>
      
    </div>
  </article>

  </div>
          </div>
              
        
      
        <div class="module-products__buttons">
          
  <a class="btn btn-outline-primary" href="http://localhost:8080/new-products">
    All new products
    <i class="material-icons" aria-hidden="true">&#xE315;</i>
  </a>

        </div>
      
    </div>
  </section>

<?php }
}
