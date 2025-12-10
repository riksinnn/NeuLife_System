<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About NeuLife</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    
    <style>
        .life-gradient {
            background: linear-gradient(90deg, #20B2AA 0%, #3CB371 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .hero-section {
            background-color: #f8f9fa; /* Light background for hero */
            padding: 100px 0;
            text-align: center;
        }
        .mission-icon {
            color: #0d6efd; /* Primary blue color */
        }
        .team-member {
            transition: transform 0.2s;
        }
        .team-member:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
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
   
    <div class="hero-section">
        <div class="container">
            <h1 class="display-3 fw-bold mb-3">Welcome to NeuLife.</h1>
            <p class="lead text-muted mx-auto" style="max-width: 700px;">
                We are more than just an e-commerce platform; we are a community dedicated to bringing you the best products with an unwavering commitment to quality and customer satisfaction.
            </p>
            <a href="{{ route('products.index') }}" class="btn btn-primary btn-lg mt-4">Shop Our Collection</a>
        </div>
    </div>

    <div class="container my-5 py-5">
        <div class="row align-items-center">
            
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h2 class="fw-bold mb-4">Our Story: Building the Future of Commerce</h2>
                <p class="text-muted">
                    NeuLife is a platform where we give once cherished items a new life. Our platform revolves around the students of the University of Cebu, Lapu-lapu City, and Mandaue, where we can assess students' needs within a student-friendly budget.                 </p>
                <p class="text-muted">
                    Today, we partner with hundreds of verified sellers locally to offer thousands of products, all while maintaining the personalized touch of a small business.
                </p>
            </div>
            
            <div class="col-lg-6">
                <div class="bg-light p-5 text-center rounded-3 shadow-sm">
                    <i class="fas fa-store fa-5x text-secondary mb-3"></i>
                    <p class="mb-0 text-muted">Placeholder for Company/Warehouse Image</p>
                </div>
            </div>
        </div>
    </div>

    <hr>

    <div class="container my-5 py-5 text-center">
        <h2 class="fw-bold mb-5">Our Core Values</h2>
        <div class="row g-4">
            
            <div class="col-md-4">
                <i class="fas fa-medal fa-3x mission-icon mb-3"></i>
                <h5 class="fw-bold">Uncompromising Quality</h5>
                <p class="text-muted">Every product listed meets strict quality control standards to ensure reliability and value.</p>
            </div>
            
            <div class="col-md-4">
                <i class="fas fa-handshake fa-3x mission-icon mb-3"></i>
                <h5 class="fw-bold">Transparency and Trust</h5>
                <p class="text-muted">We maintain open communication and ethical practices in all our transactions.</p>
            </div>
            
            <div class="col-md-4">
                <i class="fas fa-lightbulb fa-3x mission-icon mb-3"></i>
                <h5 class="fw-bold">Constant Innovation</h5>
                <p class="text-muted">We continuously improve our platform to offer the fastest, easiest shopping experience possible.</p>
            </div>
        </div>
    </div>

    <hr>

    <div class="container my-5 py-5">
        <h2 class="fw-bold text-center mb-5">Meet the NeuLife Leadership</h2>
        <div class="row g-4 justify-content-center">
            
            <div class="col-md-4 col-sm-6">
                <div class="card text-center p-4 team-member border-0 shadow-sm">
                    <img src="https://via.placeholder.com/150/0d6efd/FFFFFF?text=J.D." class="rounded-circle mx-auto mb-3" alt="CEO Placeholder">
                    <h5 class="fw-bold mb-0">John Matthew Godinez</h5>
                    <p class="text-muted small">Chief Executive Officer</p>
                </div>
            </div>
            
            <div class="col-md-4 col-sm-6">
                <div class="card text-center p-4 team-member border-0 shadow-sm">
                    <img src="https://via.placeholder.com/150/198754/FFFFFF?text=A.S." class="rounded-circle mx-auto mb-3" alt="CTO Placeholder">
                    <h5 class="fw-bold mb-0">Faiza Villanueva</h5>
                    <p class="text-muted small">Chief Operating Officer</p>
                </div>
            </div>
            
            <div class="col-md-4 col-sm-6">
                <div class="card text-center p-4 team-member border-0 shadow-sm">
                    <img src="https://via.placeholder.com/150/198754/FFFFFF?text=A.S." class="rounded-circle mx-auto mb-3" alt="CTO Placeholder">
                    <h5 class="fw-bold mb-0">Ma Rexene Cabahug</h5>
                    <p class="text-muted small">Chief Financial Officer</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="card text-center p-4 team-member border-0 shadow-sm">
                    <img src="https://via.placeholder.com/150/198754/FFFFFF?text=A.S." class="rounded-circle mx-auto mb-3" alt="CTO Placeholder">
                    <h5 class="fw-bold mb-0">Louie Jhe Antigua</h5>
                    <p class="text-muted small">Chief Technology Officer</p>
                </div>
            </div>

            <div class="col-md-4 col-sm-6">
                <div class="card text-center p-4 team-member border-0 shadow-sm">
                    <img src="https://via.placeholder.com/150/198754/FFFFFF?text=A.S." class="rounded-circle mx-auto mb-3" alt="CTO Placeholder">
                    <h5 class="fw-bold mb-0">Prince Andre Abrea</h5>
                    <p class="text-muted small">Marketing Manager</p>
                </div>
            </div>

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