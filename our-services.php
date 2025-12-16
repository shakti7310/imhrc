<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

// Get all active services grouped by category
$categories = getRows("
    SELECT DISTINCT sc.*, COUNT(s.ServiceId) as ServiceCount
    FROM service_categories sc
    LEFT JOIN services s ON sc.CategoryId = s.CategoryId AND s.Status = 'active'
    WHERE sc.Status = 'active'
    GROUP BY sc.CategoryId
    ORDER BY sc.DisplayOrder
");

$pageTitle = 'Our Services - ' . APP_NAME;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <meta name="description" content="Holistic Early Intervention, Therapy, Assessments & Rehabilitation Services for Children and Adults.">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #667eea;
            --secondary-color: #48bb78;
            --accent-color: #38b6ff;
            --warning-color: #ed8936;
            --danger-color: #f56565;
        }

        * {
            font-family: 'Inter', sans-serif;
        }

        body {
            background: #f8f9fa;
            color: #333;
        }

        /* Breadcrumb */
        .breadcrumb-section {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 40px 0;
            margin-bottom: 50px;
        }

        .breadcrumb-section h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .breadcrumb-section p {
            font-size: 1.1rem;
            opacity: 0.95;
            margin-bottom: 0;
        }

        .breadcrumb {
            background-color: transparent;
            padding: 0;
            margin-bottom: 0;
        }

        .breadcrumb-item {
            color: rgba(255, 255, 255, 0.8);
        }

        .breadcrumb-item a {
            color: rgba(255, 255, 255, 1);
            text-decoration: none;
        }

        .breadcrumb-item a:hover {
            text-decoration: underline;
        }

        /* Intro Section */
        .intro-section {
            background: white;
            padding: 50px 0;
            margin-bottom: 50px;
            border-bottom: 1px solid #e0e0e0;
            text-align: center;
        }

        .intro-text {
            max-width: 800px;
            margin: 0 auto;
        }

        .intro-text p {
            font-size: 1.2rem;
            color: #666;
            line-height: 1.8;
        }

        /* Category Section */
        .category-section {
            margin-bottom: 80px;
        }

        .category-header {
            margin-bottom: 40px;
            padding-bottom: 20px;
            border-bottom: 3px solid var(--primary-color);
        }

        .category-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .category-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
        }

        .category-count {
            font-size: 0.9rem;
            color: #999;
            font-weight: 500;
        }

        /* Service Cards */
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
            margin-bottom: 40px;
        }

        .service-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
            display: flex;
            flex-direction: column;
            height: 100%;
            border-left: 5px solid var(--primary-color);
        }

        .service-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
        }

        .service-card.assessment {
            border-left-color: #667eea;
        }

        .service-card.specialized {
            border-left-color: #38b6ff;
        }

        .service-card.therapeutic {
            border-left-color: #48bb78;
        }

        .service-icon {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 15px;
        }

        .service-card.assessment .service-icon {
            background: rgba(102, 126, 234, 0.1);
            color: #667eea;
        }

        .service-card.specialized .service-icon {
            background: rgba(56, 182, 255, 0.1);
            color: #38b6ff;
        }

        .service-card.therapeutic .service-icon {
            background: rgba(72, 187, 120, 0.1);
            color: #48bb78;
        }

        .service-card-content {
            padding: 25px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .service-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #333;
            margin-bottom: 12px;
            line-height: 1.4;
        }

        .service-description {
            color: #666;
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 20px;
            flex: 1;
        }

        .service-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-top: auto;
            width: fit-content;
        }

        .service-link:hover {
            color: var(--secondary-color);
            gap: 12px;
        }

        .service-link i {
            transition: transform 0.3s ease;
        }

        .service-link:hover i {
            transform: translateX(4px);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .empty-state i {
            font-size: 64px;
            color: #ddd;
            margin-bottom: 20px;
            display: block;
        }

        /* Features Section */
        .features-section {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 60px 0;
            margin-top: 80px;
            border-radius: 12px;
            overflow: hidden;
        }

        .feature-item {
            text-align: center;
            margin-bottom: 30px;
        }

        .feature-icon {
            font-size: 48px;
            margin-bottom: 15px;
            opacity: 0.9;
        }

        .feature-title {
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .feature-desc {
            font-size: 0.95rem;
            opacity: 0.9;
            line-height: 1.6;
        }

        /* CTA Section */
        .cta-section {
            background: white;
            padding: 60px 0;
            margin-top: 80px;
            text-align: center;
        }

        .cta-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 15px;
            color: #333;
        }

        .cta-text {
            font-size: 1.1rem;
            color: #666;
            margin-bottom: 30px;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border: none;
            color: white;
            padding: 14px 40px;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .btn-primary-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 24px rgba(102, 126, 234, 0.4);
            color: white;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .breadcrumb-section h1 {
                font-size: 1.8rem;
            }

            .breadcrumb-section {
                padding: 30px 0;
                margin-bottom: 30px;
            }

            .services-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .category-title {
                font-size: 1.5rem;
            }

            .cta-title {
                font-size: 1.5rem;
            }

            .intro-section {
                padding: 30px 0;
                margin-bottom: 30px;
            }

            .category-section {
                margin-bottom: 50px;
            }

            .service-card-content {
                padding: 20px;
            }

            .service-title {
                font-size: 1.1rem;
            }

            .service-description {
                font-size: 0.9rem;
            }
        }
    </style>
</head>

<body>
   <?php include 'includes/header.php'; ?>
   	<!-- Start Page Title Area -->
<div class="breadcrumb-section">
  <div class="container">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="<?php echo BASE_URL; ?>">Home</a></li>
            <li class="breadcrumb-item active">Services</li>
        </ol>
    </nav>
    <h1><i class="fas fa-heart-pulse"></i> Our Services</h1>
    <p>Holistic Early Intervention, Therapy, Assessments & Rehabilitation Services for Children and Adults.</p>
  </div>

  <svg class="wave" viewBox="0 0 1440 320" preserveAspectRatio="none">
    <path fill="#ffffff" fill-opacity="1" 
      d="M0,64L48,90.7C96,117,192,171,288,170.7C384,171,480,117,576,85.3C672,53,768,43,864,74.7C960,107,1056,181,1152,192C1248,203,1344,149,1392,122.7L1440,96L1440,320L1392,320C1344,320,1248,320,
      1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z">
    </path>
  </svg>
</div>

<!-- BOXICONS CDN -->
<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">



<!-- Intro Section -->
<div class="intro-section">
    <div class="container">
        <div class="intro-text">
            <p>At IMHRC, we provide comprehensive mental health and rehabilitation services tailored to meet the unique needs of every individual. Our team of experienced professionals uses evidence-based therapies and holistic approaches to foster growth, healing, and resilience.</p>
        </div>
    </div>
</div>

<!-- Services Section -->
<div class="container">
    <?php if ($categories && count($categories) > 0): ?>
        <?php 
            $categoryIcons = [
                'Assessment' => 'fas fa-clipboard-check',
                'Specialized' => 'fas fa-microscope',
                'Therapeutic' => 'fas fa-heart-pulse'
            ];
        ?>
        <?php foreach ($categories as $category): ?>
            <div class="category-section">
                <div class="category-header">
                    <div class="category-title">
                        <div class="category-icon">
                            <i class="<?php echo isset($categoryIcons[$category['CategoryName']]) ? $categoryIcons[$category['CategoryName']] : 'fas fa-circle'; ?>"></i>
                        </div>
                        <div>
                            <div><?php echo htmlspecialchars($category['CategoryName']); ?></div>
                            <div class="category-count"><?php echo $category['ServiceCount']; ?> Services Available</div>
                        </div>
                    </div>
                </div>

                <?php 
                    // Get services for this category
                    $services = getRows(
                        "SELECT * FROM services 
                         WHERE CategoryId = ? AND Status = 'active' 
                         ORDER BY DisplayOrder ASC",
                        [$category['CategoryId']]
                    );
                ?>

                <?php if ($services && count($services) > 0): ?>
                    <div class="services-grid">
                        <?php foreach ($services as $service): ?>
                            <div class="service-card <?php echo strtolower($category['CategoryName']); ?>">
                                <div class="service-card-content">
                                    <div class="service-icon">
                                        <i class="<?php echo htmlspecialchars($service['ServiceIcon']); ?>"></i>
                                    </div>
                                    <h3 class="service-title"><?php echo htmlspecialchars($service['ServiceName']); ?></h3>
                                    <p class="service-description">
                                        <?php 
                                            // Strip HTML tags and limit description
                                            $desc = strip_tags($service['ServiceDescription']);
                                            echo htmlspecialchars(substr($desc, 0, 150));
                                            if (strlen($desc) > 150) echo '...';
                                        ?>
                                    </p>
                                    <a href="service-details.php?id=<?php echo $service['ServiceId']; ?>" class="service-link">
                                        Read More <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <p>No services available in this category.</p>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-heartbreak"></i>
            <h3>Services Not Available</h3>
            <p>We are currently setting up our services. Please check back soon.</p>
        </div>
    <?php endif; ?>
</div>

<!-- Features Section -->
<div class="container mt-5 mb-5">
    <div class="features-section">
        <div class="container">
            <h2 style="color: white; text-align: center; margin-bottom: 50px; font-size: 2rem; font-weight: 700;">Why Choose Our Services</h2>
            <div class="row">
                <div class="col-md-3 col-sm-6">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-award"></i>
                        </div>
                        <div class="feature-title">Expert Team</div>
                        <div class="feature-desc">Highly qualified professionals with years of experience in mental health and rehabilitation.</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <div class="feature-title">Evidence-Based</div>
                        <div class="feature-desc">All therapies and interventions are based on latest research and best practices.</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="feature-title">Personalized Care</div>
                        <div class="feature-desc">Individualized treatment plans tailored to each client's unique needs and goals.</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="feature-item">
                        <div class="feature-icon">
                            <i class="fas fa-heart-pulse"></i>
                        </div>
                        <div class="feature-title">Holistic Approach</div>
                        <div class="feature-desc">Comprehensive care addressing physical, mental, and emotional well-being.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="cta-section">
    <div class="container">
        <h2 class="cta-title">Ready to Start Your Journey?</h2>
        <p class="cta-text">Connect with our experts today and take the first step towards better mental health and well-being.</p>
        <a href="book-appointment.php" class="btn-primary-custom">
            <i class="fas fa-calendar"></i> Book an Appointment
        </a>
    </div>
</div>




  <?php include 'includes/footer.php'; ?>
    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  
</body>


</html>