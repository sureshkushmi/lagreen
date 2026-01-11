<div id="product-page" class="page-navigation">
        <div class="breadcrumb">
            <div class="container">
                <div class="breadcrumb-content">
                    <a href="#home" class="page-link" data-page="home">Home</a>
                    <span class="breadcrumb-separator">/</span>
                    <a href="#products" class="page-link" data-page="products">Products</a>
                    <span class="breadcrumb-separator">/</span>
                    <a href="#category" class="page-link" data-page="category" data-category="frozen-meat">Frozen Meat</a>
                    <span class="breadcrumb-separator">/</span>
                    <span id="current-product">Premium Angus Beef Steaks</span>
                </div>
            </div>
        </div>
        
        <section class="product-page">
            <div class="container">
                <div class="product-detail-container">
                    <div class="product-images">
                        <div class="main-product-image">
                            <img id="main-product-img" src="https://images.unsplash.com/photo-1621996346565-e3dbc353d2a5?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Product Image">
                        </div>
                        <div class="product-thumbnails">
                            <div class="product-thumbnail active">
                                <img src="https://images.unsplash.com/photo-1621996346565-e3dbc353d2a5?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Thumbnail 1">
                            </div>
                            <div class="product-thumbnail">
                                <img src="https://images.unsplash.com/photo-1544025162-d76694265947?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Thumbnail 2">
                            </div>
                            <div class="product-thumbnail">
                                <img src="https://images.unsplash.com/photo-1546833999-b9f581a1996d?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Thumbnail 3">
                            </div>
                            <div class="product-thumbnail">
                                <img src="https://images.unsplash.com/photo-1603048297172-c6094b0d12f2?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&q=80" alt="Thumbnail 4">
                            </div>
                        </div>
                    </div>
                    
                    <div class="product-detail">
                        <h1 id="product-title">Premium Angus Beef Steaks</h1>
                        <div class="product-price-large" id="product-price">
                            <span class="old-price">$29.99</span> $24.99/lb
                        </div>
                        <p class="product-description-detail" id="product-description-detail">
                            Tender, grass-fed Angus beef steaks, vacuum-sealed for maximum freshness. Our beef comes from cattle raised on open pastures without antibiotics or growth hormones. Each steak is hand-cut by our expert butchers and flash-frozen to lock in natural juices and flavor. Perfect for grilling, pan-searing, or broiling.
                        </p>
                        
                        <div class="product-actions">
                            <div class="quantity-selector">
                                <button class="quantity-minus"><i class="fas fa-minus"></i></button>
                                <input type="number" id="quantity" value="1" min="1" max="10">
                                <button class="quantity-plus"><i class="fas fa-plus"></i></button>
                            </div>
                            <button class="btn add-to-cart-btn-large" id="add-to-cart-large">
                                <i class="fas fa-shopping-cart"></i> Add to Cart
                            </button>
                            <button class="btn btn-outline">
                                <i class="fas fa-heart"></i> Add to Wishlist
                            </button>
                        </div>
                        
                        <div class="product-meta">
                            <div class="meta-item">
                                <i class="fas fa-truck"></i>
                                <div>
                                    <strong>Free Shipping</strong>
                                    <p>On orders over $50</p>
                                </div>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-undo"></i>
                                <div>
                                    <strong>30-Day Returns</strong>
                                    <p>Money-back guarantee</p>
                                </div>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-leaf"></i>
                                <div>
                                    <strong>100% Organic</strong>
                                    <p>Certified organic</p>
                                </div>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-shield-alt"></i>
                                <div>
                                    <strong>Quality Guarantee</strong>
                                    <p>Premium quality assured</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="product-specs">
                            <h3>Product Specifications</h3>
                            <ul id="product-specs">
                                <li><strong>Weight:</strong> 1 lb per package</li>
                                <li><strong>Type:</strong> Angus Beef Steaks</li>
                                <li><strong>Cut:</strong> Ribeye, Sirloin, or Filet</li>
                                <li><strong>Source:</strong> Grass-fed, pasture-raised</li>
                                <li><strong>Storage:</strong> Keep frozen at -18°C or below</li>
                                <li><strong>Shelf Life:</strong> 12 months frozen</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        
        <!-- Related Products Section -->
        <section class="related-products-section">
            <div class="container">
                <div class="section-title">
                    <h2>You May Also Like</h2>
                    <div class="title-underline"></div>
                    <p>Check out these related products that our customers love</p>
                </div>
                
                <div class="related-products-tabs">
                    <button class="related-tab active" data-related="similar">Similar Products</button>
                    <button class="related-tab" data-related="popular">Popular in Category</button>
                    <button class="related-tab" data-related="recent">Recently Viewed</button>
                </div>
                
                <div class="related-products-content active" id="similar-products">
                    <div class="related-products-grid">
                        <!-- Similar Product 1 -->
                        <div class="product-card">
                            <div class="product-image">
                                <img src="https://images.unsplash.com/photo-1544025162-d76694265947?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Organic Chicken Breast">
                            </div>
                            <div class="product-info">
                                <h3 class="product-title"><a href="#product" class="page-link" data-page="product" data-id="9">Organic Chicken Breast</a></h3>
                                <p class="product-description">Boneless, skinless chicken breast from free-range chickens.</p>
                                <div class="product-price">
                                    <span class="price">$12.99/lb</span>
                                    <button class="btn add-to-cart-btn" data-product-id="9">Add to Cart</button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Similar Product 2 -->
                        <div class="product-card">
                            <div class="product-badge sale-badge">SALE</div>
                            <div class="product-image">
                                <img src="https://images.unsplash.com/photo-1546833999-b9f581a1996d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="New Zealand Lamb Chops">
                            </div>
                            <div class="product-info">
                                <h3 class="product-title"><a href="#product" class="page-link" data-page="product" data-id="10">New Zealand Lamb Chops</a></h3>
                                <p class="product-description">Tender lamb chops from grass-fed New Zealand lamb.</p>
                                <div class="product-price">
                                    <div>
                                        <span class="old-price">$18.99</span>
                                        <span class="price">$15.99/lb</span>
                                    </div>
                                    <button class="btn add-to-cart-btn" data-product-id="10">Add to Cart</button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Similar Product 3 -->
                        <div class="product-card">
                            <div class="product-image">
                                <img src="https://images.unsplash.com/photo-1546833999-b9f581a1996d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="New Zealand Lamb Chops">
                            </div>
                            <div class="product-info">
                                <h3 class="product-title"><a href="#product" class="page-link" data-page="product" data-id="11">Pork Tenderloin</a></h3>
                                <p class="product-description">Lean pork tenderloin, perfect for roasting or grilling.</p>
                                <div class="product-price">
                                    <span class="price">$9.99/lb</span>
                                    <button class="btn add-to-cart-btn" data-product-id="11">Add to Cart</button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Similar Product 4 -->
                        <div class="product-card">
                            <div class="product-badge new-badge">NEW</div>
                            <div class="product-image">
                                <img src="https://images.unsplash.com/photo-1602476527208-3d6b5b4d1c9f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Turkey Breast">
                            </div>
                            <div class="product-info">
                                <h3 class="product-title"><a href="#product" class="page-link" data-page="product" data-id="12">Turkey Breast</a></h3>
                                <p class="product-description">Boneless turkey breast, great for healthy meals.</p>
                                <div class="product-price">
                                    <span class="price">$8.99/lb</span>
                                    <button class="btn add-to-cart-btn" data-product-id="12">Add to Cart</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="related-products-content" id="popular-products">
                    <div class="related-products-grid">
                        <!-- Popular Product 1 -->
                        <div class="product-card">
                            <div class="product-badge sale-badge">BESTSELLER</div>
                            <div class="product-image">
                                <img src="https://images.unsplash.com/photo-1544025162-d76694265947?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Organic Chicken Breast">
                            </div>
                            <div class="product-info">
                                <h3 class="product-title"><a href="#product" class="page-link" data-page="product" data-id="9">Organic Chicken Breast</a></h3>
                                <p class="product-description">Boneless, skinless chicken breast from free-range chickens.</p>
                                <div class="product-price">
                                    <span class="price">$12.99/lb</span>
                                    <button class="btn add-to-cart-btn" data-product-id="9">Add to Cart</button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Popular Product 2 -->
                        <div class="product-card">
                            <div class="product-badge sale-badge">BESTSELLER</div>
                            <div class="product-image">
                                <img src="https://images.unsplash.com/photo-1546833999-b9f581a1996d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="New Zealand Lamb Chops">
                            </div>
                            <div class="product-info">
                                <h3 class="product-title"><a href="#product" class="page-link" data-page="product" data-id="10">New Zealand Lamb Chops</a></h3>
                                <p class="product-description">Tender lamb chops from grass-fed New Zealand lamb.</p>
                                <div class="product-price">
                                    <div>
                                        <span class="old-price">$18.99</span>
                                        <span class="price">$15.99/lb</span>
                                    </div>
                                    <button class="btn add-to-cart-btn" data-product-id="10">Add to Cart</button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Popular Product 3 -->
                        <div class="product-card">
                            <div class="product-badge sale-badge">BESTSELLER</div>
                            <div class="product-image">
                                <img src="https://images.unsplash.com/photo-1544025162-d76694265947?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Organic Chicken Breast">
                            </div>
                            <div class="product-info">
                                <h3 class="product-title"><a href="#product" class="page-link" data-page="product" data-id="11">Pork Tenderloin</a></h3>
                                <p class="product-description">Lean pork tenderloin, perfect for roasting or grilling.</p>
                                <div class="product-price">
                                    <span class="price">$9.99/lb</span>
                                    <button class="btn add-to-cart-btn" data-product-id="11">Add to Cart</button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Popular Product 4 -->
                        <div class="product-card">
                            <div class="product-badge sale-badge">BESTSELLER</div>
                            <div class="product-image">
                               <img src="https://images.unsplash.com/photo-1544025162-d76694265947?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Organic Chicken Breast">
                            </div>
                            <div class="product-info">
                                <h3 class="product-title"><a href="#product" class="page-link" data-page="product" data-id="12">Turkey Breast</a></h3>
                                <p class="product-description">Boneless turkey breast, great for healthy meals.</p>
                                <div class="product-price">
                                    <span class="price">$8.99/lb</span>
                                    <button class="btn add-to-cart-btn" data-product-id="12">Add to Cart</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="related-products-content" id="recent-products">
                    <div class="related-products-grid">
                        <!-- Recent Product 1 -->
                        <div class="product-card">
                            <div class="product-image">
                                <img src="https://images.unsplash.com/photo-1544025162-d76694265947?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="Organic Chicken Breast">
                            </div>
                            <div class="product-info">
                                <h3 class="product-title"><a href="#product" class="page-link" data-page="product" data-id="9">Organic Chicken Breast</a></h3>
                                <p class="product-description">Boneless, skinless chicken breast from free-range chickens.</p>
                                <div class="product-price">
                                    <span class="price">$12.99/lb</span>
                                    <button class="btn add-to-cart-btn" data-product-id="9">Add to Cart</button>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Recent Product 2 -->
                        <div class="product-card">
                            <div class="product-image">
                                <img src="https://images.unsplash.com/photo-1546833999-b9f581a1996d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80" alt="New Zealand Lamb Chops">
                            </div>
                            <div class="product-info">
                                <h3 class="product-title"><a href="#product" class="page-link" data-page="product" data-id="10">New Zealand Lamb Chops</a></h3>
                                <p class="product-description">Tender lamb chops from grass-fed New Zealand lamb.</p>
                                <div class="product-price">
                                    <div>
                                        <span class="old-price">$18.99</span>
                                        <span class="price">$15.99/lb</span>
                                    </div>
                                    <button class="btn add-to-cart-btn" data-product-id="10">Add to Cart</button>
                                </div>
                            </div>
                        </div>
                        
                       
                     
                    </div>
                </div>
            </div>
        </section>
    </div>