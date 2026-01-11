
        // Product Data
        const productsData = {
            'frozen-meat': {
                title: 'Frozen Meat',
                description: 'Discover our premium selection of frozen meats. All our meats are sourced from trusted farms that prioritize animal welfare and sustainable practices. We offer grass-fed beef, free-range chicken, pasture-raised lamb, and more. Each product is flash-frozen at peak freshness to preserve nutrients and flavor.',
                products: [
                    {
                        id: 1,
                        name: 'Premium Angus Beef Steaks',
                        description: 'Tender, grass-fed Angus beef steaks, vacuum-sealed for freshness.',
                        price: 24.99,
                        oldPrice: 29.99,
                        image: 'https://images.unsplash.com/photo-1544025162-d76694265947?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                        badge: 'sale'
                    },
                    {
                        id: 9,
                        name: 'Organic Chicken Breast',
                        description: 'Boneless, skinless chicken breast from free-range chickens.',
                        price: 12.99,
                        oldPrice: null,
                        image: 'https://images.unsplash.com/photo-1544025162-d76694265947?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                        badge: null
                    },
                    {
                        id: 10,
                        name: 'New Zealand Lamb Chops',
                        description: 'Tender lamb chops from grass-fed New Zealand lamb.',
                        price: 15.99,
                        oldPrice: 18.99,
                        image: 'https://images.unsplash.com/photo-1546833999-b9f581a1996d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                        badge: 'sale'
                    },
                    {
                        id: 11,
                        name: 'Pork Tenderloin',
                        description: 'Lean pork tenderloin, perfect for roasting or grilling.',
                        price: 9.99,
                        oldPrice: null,
                      image: 'https://images.unsplash.com/photo-1529692236671-f1f6cf9683ba?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                        badge: null
                    },
                    {
                        id: 12,
                        name: 'Turkey Breast',
                        description: 'Boneless turkey breast, great for healthy meals.',
                        price: 8.99,
                        oldPrice: null,
                       image: 'https://images.unsplash.com/photo-1529692236671-f1f6cf9683ba?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                        badge: 'new'
                    },
                    {
                        id: 13,
                        name: 'Ground Beef (80/20)',
                        description: 'Premium ground beef, perfect for burgers and meatballs.',
                        price: 7.99,
                        oldPrice: 8.99,
                        image: 'https://images.unsplash.com/photo-1529692236671-f1f6cf9683ba?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                        badge: 'sale'
                    }
                ]
            },
            'dairy': {
                title: 'Milk & Dairy',
                description: 'Explore our range of organic dairy products. From fresh milk to artisanal cheeses and creamy yogurts, all our dairy comes from cows raised on organic pastures without antibiotics or hormones. We prioritize animal welfare and sustainable farming practices.',
                products: [
                    {
                        id: 4,
                        name: 'Organic Greek Yogurt 500g',
                        description: 'Creamy Greek yogurt, high protein, no artificial preservatives.',
                        price: 6.99,
                        oldPrice: 8.29,
                        image: 'https://images.unsplash.com/photo-1615485290382-441e4d049cb5?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                        badge: 'sale'
                    },
                    {
                        id: 14,
                        name: 'Organic Whole Milk 1L',
                        description: 'Fresh, creamy whole milk from grass-fed cows.',
                        price: 4.99,
                        oldPrice: null,
                        image: 'https://images.unsplash.com/photo-1563636619-e9143da7973b?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                        badge: null
                    },
                    {
                        id: 15,
                        name: 'Cheddar Cheese Block',
                        description: 'Aged cheddar cheese, sharp and flavorful.',
                        price: 8.49,
                        oldPrice: null,
                        image: 'https://images.unsplash.com/photo-1566305977571-5666677c6e98?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                        badge: null
                    }
                ]
            },
            'chocolate': {
                title: 'Chocolate',
                description: 'Indulge in our premium selection of organic chocolates. From rich dark chocolate to creamy milk varieties, all our chocolates are made with ethically sourced cocoa and natural ingredients. Perfect for snacking, baking, or gifting.',
                products: [
                    {
                        id: 3,
                        name: 'Belgian Dark Chocolate Bar',
                        description: '70% cocoa dark chocolate, rich flavor, perfect for baking or snacking.',
                        price: 4.99,
                        oldPrice: null,
                        image: 'https://images.unsplash.com/photo-1592924357228-91a4daadcfea?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                        badge: null
                    },
                    {
                        id: 16,
                        name: 'Organic Milk Chocolate',
                        description: 'Creamy milk chocolate with 35% cocoa content.',
                        price: 3.99,
                        oldPrice: 4.49,
                        image: 'https://images.unsplash.com/photo-1575377427642-087cf684f29d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80',
                        badge: 'sale'
                    }
                ]
            }
        };

        // Individual Product Data
        const productDetails = {
            1: {
                title: 'Premium Angus Beef Steaks',
                price: '$24.99/lb',
                oldPrice: '$29.99',
                description: 'Tender, grass-fed Angus beef steaks, vacuum-sealed for maximum freshness. Our beef comes from cattle raised on open pastures without antibiotics or growth hormones. Each steak is hand-cut by our expert butchers and flash-frozen to lock in natural juices and flavor. Perfect for grilling, pan-searing, or broiling.',
                category: 'frozen-meat',
                images: [
                    'https://images.unsplash.com/photo-1621996346565-e3dbc353d2a5?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1544025162-d76694265947?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1546833999-b9f581a1996d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                    'https://images.unsplash.com/photo-1603048297172-c6094b0d12f2?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
                ]
            },
            2: {
                title: 'Organic Coconut Water 1L',
                price: '$5.49',
                oldPrice: null,
                description: '100% pure coconut water, no added sugar, rich in electrolytes. Sourced from young green coconuts in Thailand, this refreshing beverage is packed with potassium and other essential minerals. Perfect for hydration after workouts or as a healthy alternative to sugary drinks.',
                category: 'drinks',
                images: [
                    'https://images.unsplash.com/photo-1563245372-f21724e3856d?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'
                ]
            }
        };

        document.addEventListener('DOMContentLoaded', function() {
            // Mobile Menu Toggle
            const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
            const primaryMenu = document.querySelector('.primary-menu');
            const mobileMenuOverlay = document.querySelector('.mobile-menu-overlay');
            
            function toggleMobileMenu() {
                primaryMenu.classList.toggle('active');
                mobileMenuOverlay.classList.toggle('active');
                document.body.style.overflow = primaryMenu.classList.contains('active') ? 'hidden' : 'auto';
            }
            
            mobileMenuToggle.addEventListener('click', toggleMobileMenu);
            mobileMenuOverlay.addEventListener('click', toggleMobileMenu);
            
            // Mobile Search Toggle
            const mobileSearchToggle = document.querySelector('.mobile-search-toggle');
            const headerSearch = document.querySelector('.header-search');
            const searchInput = document.getElementById('search-input');
            
            mobileSearchToggle.addEventListener('click', function() {
                headerSearch.classList.toggle('active');
                if (headerSearch.classList.contains('active') && searchInput) {
                    setTimeout(() => searchInput.focus(), 100);
                }
            });
            
            // Close search when clicking outside
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.header-search') && !e.target.closest('.mobile-search-toggle')) {
                    headerSearch.classList.remove('active');
                }
            });
            
            // Close menu when clicking on a link
            document.querySelectorAll('.primary-menu a').forEach(link => {
                link.addEventListener('click', () => {
                    if (primaryMenu.classList.contains('active')) {
                        toggleMobileMenu();
                    }
                });
            });
            
            // Mobile Dropdown Toggle
            document.querySelectorAll('.mobile-dropdown-toggle').forEach(toggle => {
                toggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    e.stopPropagation();
                    const subMenu = this.closest('.menu-item-has-children').querySelector('.sub-menu');
                    subMenu.classList.toggle('active');
                    this.innerHTML = subMenu.classList.contains('active') ? 
                        '<i class="fas fa-chevron-up"></i>' : 
                        '<i class="fas fa-chevron-down"></i>';
                });
            });
            
            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.menu-item-has-children')) {
                    document.querySelectorAll('.sub-menu').forEach(subMenu => {
                        subMenu.classList.remove('active');
                    });
                    document.querySelectorAll('.mobile-dropdown-toggle').forEach(toggle => {
                        toggle.innerHTML = '<i class="fas fa-chevron-down"></i>';
                    });
                }
            });
            
            // Hero Slider
            const slides = document.querySelectorAll('.slide');
            const dots = document.querySelectorAll('.slider-dot');
            const prevBtn = document.querySelector('.slider-arrow.prev');
            const nextBtn = document.querySelector('.slider-arrow.next');
            let currentSlide = 0;
            let slideInterval;
            
            function showSlide(n) {
                slides.forEach(slide => slide.classList.remove('active'));
                dots.forEach(dot => dot.classList.remove('active'));
                currentSlide = (n + slides.length) % slides.length;
                slides[currentSlide].classList.add('active');
                dots[currentSlide].classList.add('active');
            }
            
            function nextSlide() {
                showSlide(currentSlide + 1);
            }
            
            function prevSlide() {
                showSlide(currentSlide - 1);
            }
            
            if (nextBtn && prevBtn) {
                nextBtn.addEventListener('click', nextSlide);
                prevBtn.addEventListener('click', prevSlide);
            }
            
            if (dots.length > 0) {
                dots.forEach((dot, index) => {
                    dot.addEventListener('click', () => showSlide(index));
                });
            }
            
            if (slides.length > 0) {
                slideInterval = setInterval(nextSlide, 6000);
                
                const sliderContainer = document.querySelector('.slider-container');
                if (sliderContainer) {
                    sliderContainer.addEventListener('mouseenter', () => clearInterval(slideInterval));
                    sliderContainer.addEventListener('mouseleave', () => {
                        clearInterval(slideInterval);
                        slideInterval = setInterval(nextSlide, 6000);
                    });
                }
            }
            
            // Page Navigation
            function showPage(pageName, category = null, productId = null) {
                document.querySelectorAll('.page-navigation').forEach(page => {
                    page.classList.remove('active');
                });
                
                const pageElement = document.getElementById(`${pageName}-page`);
                if (pageElement) {
                    pageElement.classList.add('active');
                    
                    document.querySelectorAll('.primary-menu li').forEach(item => {
                        item.classList.remove('current-menu-item');
                    });
                    
                    const currentLink = document.querySelector(`.primary-menu a[data-page="${pageName}"]`);
                    if (currentLink && currentLink.closest('li')) {
                        currentLink.closest('li').classList.add('current-menu-item');
                    }
                    
                    window.scrollTo(0, 0);
                    
                    if (primaryMenu.classList.contains('active')) {
                        toggleMobileMenu();
                    }
                    
                    if (headerSearch.classList.contains('active')) {
                        headerSearch.classList.remove('active');
                    }
                    
                    // Load category page content
                    if (pageName === 'category' && category) {
                        loadCategoryPage(category);
                    }
                    
                    // Load product page content
                    if (pageName === 'product' && productId) {
                        loadProductPage(productId);
                    }
                }
            }
            
            // Page link navigation
            document.querySelectorAll('.page-link').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const page = this.getAttribute('data-page');
                    const category = this.getAttribute('data-category');
                    const productId = this.getAttribute('data-id');
                    
                    showPage(page, category, productId);
                });
            });
            
            // Load Category Page
            function loadCategoryPage(category) {
                const categoryData = productsData[category];
                if (!categoryData) return;
                
                // Update breadcrumb
                document.getElementById('current-category').textContent = categoryData.title;
                
                // Update category title and description
                document.getElementById('category-title').textContent = categoryData.title;
                document.getElementById('category-description').textContent = categoryData.description;
                
                // Load products
                const container = document.getElementById('category-products-container');
                container.innerHTML = '';
                
                categoryData.products.forEach(product => {
                    const productCard = document.createElement('div');
                    productCard.className = 'product-card';
                    
                    let badgeHtml = '';
                    if (product.badge === 'sale') {
                        badgeHtml = '<div class="product-badge sale-badge">SALE</div>';
                    } else if (product.badge === 'new') {
                        badgeHtml = '<div class="product-badge new-badge">NEW</div>';
                    }
                    
                    let priceHtml = '';
                    if (product.oldPrice) {
                        priceHtml = `
                            <div>
                                <span class="old-price">$${product.oldPrice.toFixed(2)}</span>
                                <span class="price">$${product.price.toFixed(2)}</span>
                            </div>
                        `;
                    } else {
                        priceHtml = `<span class="price">$${product.price.toFixed(2)}</span>`;
                    }
                    
                    productCard.innerHTML = `
                        ${badgeHtml}
                        <div class="product-image">
                            <img src="${product.image}" alt="${product.name}">
                        </div>
                        <div class="product-info">
                            <h3 class="product-title"><a href="#product" class="page-link" data-page="product" data-id="${product.id}">${product.name}</a></h3>
                            <p class="product-description">${product.description}</p>
                            <div class="product-price">
                                ${priceHtml}
                                <button class="btn add-to-cart-btn" data-product-id="${product.id}">Add to Cart</button>
                            </div>
                        </div>
                    `;
                    
                    container.appendChild(productCard);
                });
                
                // Re-attach event listeners to new product links
                document.querySelectorAll('.product-title a').forEach(link => {
                    link.addEventListener('click', function(e) {
                        e.preventDefault();
                        const productId = this.getAttribute('data-id');
                        showPage('product', null, productId);
                    });
                });
                
                // Re-attach event listeners to add to cart buttons
                attachAddToCartListeners();
            }
            
            // Load Product Page
            function loadProductPage(productId) {
                const productData = productDetails[productId];
                if (!productData) return;
                
                // Update breadcrumb
                document.getElementById('current-product').textContent = productData.title;
                
                // Update product details
                document.getElementById('product-title').textContent = productData.title;
                
                let priceHtml = '';
                if (productData.oldPrice) {
                    priceHtml = `<span class="old-price">${productData.oldPrice}</span> ${productData.price}`;
                } else {
                    priceHtml = productData.price;
                }
                document.getElementById('product-price').innerHTML = priceHtml;
                
                document.getElementById('product-description-detail').textContent = productData.description;
                
                // Update main image
                document.getElementById('main-product-img').src = productData.images[0];
                
                // Update thumbnails
                const thumbnailsContainer = document.querySelector('.product-thumbnails');
                thumbnailsContainer.innerHTML = '';
                
                productData.images.forEach((img, index) => {
                    const thumbnail = document.createElement('div');
                    thumbnail.className = `product-thumbnail ${index === 0 ? 'active' : ''}`;
                    thumbnail.innerHTML = `<img src="${img}" alt="Thumbnail ${index + 1}">`;
                    thumbnail.addEventListener('click', function() {
                        document.querySelectorAll('.product-thumbnail').forEach(t => t.classList.remove('active'));
                        this.classList.add('active');
                        document.getElementById('main-product-img').src = img;
                    });
                    thumbnailsContainer.appendChild(thumbnail);
                });
                
                // Update add to cart button
                document.getElementById('add-to-cart-large').setAttribute('data-product-id', productId);
                
                // Update breadcrumb category link
                const categoryLink = document.querySelector('.breadcrumb-content a[data-page="category"]');
                categoryLink.setAttribute('data-category', productData.category);
            }
            
            // Quantity Selector
            const quantityMinus = document.querySelector('.quantity-minus');
            const quantityPlus = document.querySelector('.quantity-plus');
            const quantityInput = document.getElementById('quantity');
            
            if (quantityMinus && quantityPlus && quantityInput) {
                quantityMinus.addEventListener('click', function() {
                    let value = parseInt(quantityInput.value);
                    if (value > 1) {
                        quantityInput.value = value - 1;
                    }
                });
                
                quantityPlus.addEventListener('click', function() {
                    let value = parseInt(quantityInput.value);
                    if (value < 10) {
                        quantityInput.value = value + 1;
                    }
                });
            }
            
            // Related Products Tabs
            const relatedTabs = document.querySelectorAll('.related-tab');
            const relatedContents = document.querySelectorAll('.related-products-content');
            
            relatedTabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    const tabId = this.getAttribute('data-related');
                    
                    // Update active tab
                    relatedTabs.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');
                    
                    // Show corresponding content
                    relatedContents.forEach(content => {
                        content.classList.remove('active');
                        if (content.id === `${tabId}-products`) {
                            content.classList.add('active');
                        }
                    });
                });
            });
            
            // Add to cart functionality
            const cartCount = document.querySelector('.cart-count');
            let cartItems = 3;
            
            function addToCart(productId) {
                cartItems++;
                if (cartCount) {
                    cartCount.textContent = cartItems;
                }
                
                // Show notification
                showNotification('Product added to cart successfully!');
            }
            
            function attachAddToCartListeners() {
                document.querySelectorAll('.add-to-cart-btn').forEach(button => {
                    button.addEventListener('click', function() {
                        const productId = this.getAttribute('data-product-id');
                        addToCart(productId);
                        
                        const originalText = this.innerHTML;
                        this.innerHTML = '<i class="fas fa-check"></i> Added!';
                        this.style.backgroundColor = '#4CAF50';
                        
                        setTimeout(() => {
                            this.innerHTML = originalText;
                            this.style.backgroundColor = '';
                        }, 2000);
                    });
                });
                
                // Large add to cart button on product page
                const addToCartLarge = document.getElementById('add-to-cart-large');
                if (addToCartLarge) {
                    addToCartLarge.addEventListener('click', function() {
                        const productId = this.getAttribute('data-product-id');
                        const quantity = parseInt(document.getElementById('quantity').value);
                        
                        // Add multiple items based on quantity
                        for (let i = 0; i < quantity; i++) {
                            addToCart(productId);
                        }
                        
                        const originalText = this.innerHTML;
                        this.innerHTML = `<i class="fas fa-check"></i> Added ${quantity} Item${quantity > 1 ? 's' : ''}!`;
                        this.style.backgroundColor = '#4CAF50';
                        
                        setTimeout(() => {
                            this.innerHTML = originalText;
                            this.style.backgroundColor = '';
                        }, 2000);
                    });
                }
            }
            
            attachAddToCartListeners();
            
            // Form submission
            document.getElementById('homeContactForm')?.addEventListener('submit', function(e) {
                e.preventDefault();
                showNotification('Thank you for your message! We will get back to you soon.');
                this.reset();
            });
            
            // Category filter functionality
            const sortBySelect = document.getElementById('sort-by');
            const filterBySelect = document.getElementById('filter-by');
            
            if (sortBySelect) {
                sortBySelect.addEventListener('change', function() {
                    // In a real implementation, this would sort the products
                    showNotification(`Sorted by: ${this.options[this.selectedIndex].text}`);
                });
            }
            
            if (filterBySelect) {
                filterBySelect.addEventListener('change', function() {
                    // In a real implementation, this would filter the products
                    showNotification(`Filtered by: ${this.options[this.selectedIndex].text}`);
                });
            }
            
            // Show notification function
            function showNotification(message) {
                const notification = document.createElement('div');
                notification.style.cssText = `
                    position: fixed;
                    top: 20px;
                    right: 20px;
                    background: var(--primary-color);
                    color: white;
                    padding: 15px 20px;
                    border-radius: 5px;
                    z-index: 10000;
                    box-shadow: var(--shadow);
                    animation: slideIn 0.3s ease;
                    max-width: 300px;
                    display: flex;
                    align-items: center;
                    gap: 10px;
                `;
                notification.innerHTML = `<i class="fas fa-check-circle"></i> ${message}`;
                document.body.appendChild(notification);
                
                setTimeout(() => {
                    notification.style.animation = 'slideOut 0.3s ease';
                    setTimeout(() => notification.remove(), 300);
                }, 3000);
            }
            
            // Add CSS for animations
            const style = document.createElement('style');
            style.textContent = `
                @keyframes slideIn {
                    from { transform: translateX(100%); opacity: 0; }
                    to { transform: translateX(0); opacity: 1; }
                }
                @keyframes slideOut {
                    from { transform: translateX(0); opacity: 1; }
                    to { transform: translateX(100%); opacity: 0; }
                }
                @keyframes fadeIn {
                    from { opacity: 0; }
                    to { opacity: 1; }
                }
            `;
            document.head.appendChild(style);
            
            // Window resize handler
            window.addEventListener('resize', function() {
                if (window.innerWidth > 992 && primaryMenu.classList.contains('active')) {
                    toggleMobileMenu();
                }
            });
        });
    