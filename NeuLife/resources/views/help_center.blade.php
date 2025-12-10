<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Help Center | NeuLife</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        /* Custom Styles for Help Center */
        .life-gradient {
            background: linear-gradient(90deg, #20B2AA 0%, #3CB371 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .help-header {
            background-color: #f8f9fa; /* Light gray background */
            padding: 80px 0;
            margin-bottom: 40px;
            text-align: center;
        }
        .help-search-box {
            max-width: 600px;
            margin: 0 auto;
        }
        .topic-card {
            transition: transform 0.2s;
        }
        .topic-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .accordion-button:focus {
            box-shadow: none;
        }
        .accordion-button:not(.collapsed) {
            color: #0d6efd; /* Primary blue for expanded state */
            background-color: #e9ecef; /* Light background for active question */
        }
    </style>
</head>
<body>
            <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
    <div class="container-fluid container-lg">
        
        <a class="navbar-brand d-flex align-items-center gap-1" href="{{ route('home') }}">
            <img src="{{ asset('uploads/NeuLife Logo.png') }}" alt="NeuLife Logo" style="height: 55px; filter: sepia(100%) saturate(300%) hue-rotate(140deg) brightness(0.9);">
            <h3 class="fw-bold mb-0">
                <span class="text-primary">Neu</span><span class="life-gradient">Life</span>
            </h3>
        </a>

        <div class="ms-auto">
            <a href="{{ route('home') }}" class="btn btn-outline-primary">
                <i class="fas fa-home me-2"></i> Back to Home
            </a>
        </div>

    </div>
</nav>
    <div class="help-header">
        <div class="container">
    
                <h1 class="display-4 fw-bold mb-0 ms-3">How Can We Help You?</h1>
            </div>
            <p class="lead text-muted">Find answers quickly with our comprehensive guides and FAQs.</p>
            
            <div class="help-search-box mt-4">
                <div class="input-group input-group-lg shadow-sm">
                    <input type="text" class="form-control" placeholder="Search for shipping, returns, payment, etc." aria-label="Search help topics">
                    <button class="btn btn-primary" type="button"><i class="fas fa-search"></i> Search</button>
                </div>
            </div>
            
        </div>
    </div>

    <div class="container my-5">
        
        <h2 class="mb-4 text-center">Popular Topics</h2>
        <div class="row g-4 mb-5">
            
            <div class="col-md-4">
                <div class="card p-4 topic-card border-0 shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-shopping-bag fa-2x text-primary mb-3"></i>
                        <h5 class="card-title fw-bold">Orders & Shipping</h5>
                        <p class="card-text text-muted">Track your package, check delivery times, and manage returns.</p>
                        <a href="#" class="btn btn-sm btn-outline-primary">View Articles</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card p-4 topic-card border-0 shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-credit-card fa-2x text-success mb-3"></i>
                        <h5 class="card-title fw-bold">Payment & Billing</h5>
                        <p class="card-text text-muted">Information on payment methods, invoices, and refunds.</p>
                        <a href="#" class="btn btn-sm btn-outline-success">View Articles</a>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card p-4 topic-card border-0 shadow-sm">
                    <div class="card-body">
                        <i class="fas fa-user-circle fa-2x text-warning mb-3"></i>
                        <h5 class="card-title fw-bold">Account Management</h5>
                        <p class="card-text text-muted">Update profile details, manage security, and reset password.</p>
                        <a href="#" class="btn btn-sm btn-outline-warning">View Articles</a>
                    </div>
                </div>
            </div>
        </div>

        <hr class="my-5">

        <h2 class="mb-4 text-center">Frequently Asked Questions</h2>
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="accordion" id="faqAccordion">
                    
                    <div class="accordion-item shadow-sm mb-3">
                        <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                                How can I track my order?
                            </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                You can track your order using the **tracking number** provided in your shipping confirmation email. Simply click the tracking link or enter the number on our courier's website. If you are logged in, you can also find the tracking link under **"My Orders"** in your account dashboard.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item shadow-sm mb-3">
                        <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                What is your return policy?
                            </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                We accept returns within **30 days** of delivery for most items. Items must be unused, in original packaging, and in resalable condition. Please visit our dedicated <a href="#" class="text-primary">Returns Page</a> for detailed instructions on how to initiate a return.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item shadow-sm mb-3">
                        <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                Which payment methods do you accept?
                            </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                We accept major credit and debit cards (Visa, Mastercard, Amex), PayPal, and **Cash on Delivery (COD)** in select regions. All payments are processed securely.
                            </div>
                        </div>
                    </div>
                    
                    <div class="accordion-item shadow-sm mb-3">
                        <h2 class="accordion-header" id="headingFour">
                            <button class="accordion-button collapsed fw-bold" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                                Can I change my shipping address after placing an order?
                            </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#faqAccordion">
                            <div class="accordion-body">
                                Address changes are **not guaranteed** after an order is placed. Please contact our support team immediately at **[Your Phone Number]** or **[Your Support Email]** with your order number. We will do our best to update the address before shipment.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <hr class="my-5">
        
        <div class="text-center p-5 bg-light rounded-3">
            <h2 class="mb-3">Still Need Help?</h2>
            <p class="lead">If you can't find the answer you're looking for, our support team is ready to assist you.</p>
            <a href="#" class="btn btn-lg btn-secondary me-3"><i class="fas fa-envelope me-2"></i> Contact Us</a>
            <a href="#" class="btn btn-lg btn-outline-secondary"><i class="fas fa-comment-alt me-2"></i> Live Chat</a>
        </div>

    </div>

    {{-- Footer --}}
    <footer class="bg-dark text-white py-5 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center mb-4">
                    <div class="d-flex align-items-center justify-content-center gap-1">
                        <img src="{{ asset('uploads/NeuLife Logo.png') }}" alt="NeuLife Logo" style="height: 45px; filter: sepia(100%) saturate(300%) hue-rotate(140deg) brightness(0.9);">
                        <h3 class="fw-bold mb-0">
                            <span style="color: #0d6efd;">Neu</span><span class="life-gradient">Life</span>
                        </h3>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-12">
                    <nav class="d-flex justify-content-center gap-4 mb-4">
                        <a href="{{ route('home') }}" class="text-white text-decoration-none text-uppercase">Home</a>
                        <a href="{{ route('products.index') }}" class="text-white text-decoration-none text-uppercase">Products</a>
                        <a href="{{ route('help.index') }}" class="text-white text-decoration-none text-uppercase">Help Center</a>
                        <a href="{{ route('about.index') }}" class="text-white text-decoration-none text-uppercase">About</a>
                        <a href="{{ route('home') }}#contact" class="text-white text-decoration-none text-uppercase">Contact</a>
                    </nav>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 text-center mb-4">
                    <div class="d-flex justify-content-center gap-3">
                        <a href="#" class="text-white" style="width: 40px; height: 40px; border: 1px solid rgba(255,255,255,0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="text-white" style="width: 40px; height: 40px; border: 1px solid rgba(255,255,255,0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="text-white" style="width: 40px; height: 40px; border: 1px solid rgba(255,255,255,0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                            <i class="fab fa-pinterest-p"></i>
                        </a>
                        <a href="#" class="text-white" style="width: 40px; height: 40px; border: 1px solid rgba(255,255,255,0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a href="#" class="text-white" style="width: 40px; height: 40px; border: 1px solid rgba(255,255,255,0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; text-decoration: none;">
                            <i class="fab fa-instagram"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 text-center">
                    <p class="text-muted mb-2" style="font-size: 0.9rem;">
                        <a href="#" class="text-muted text-decoration-none me-3">Terms & Conditions</a>
                        <a href="#" class="text-muted text-decoration-none">Privacy Policy</a>
                    </p>
                    <p class="text-muted mb-0" style="font-size: 0.85rem;">
                        Copyright © {{ date('Y') }} NeuLife. All rights reserved.
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>