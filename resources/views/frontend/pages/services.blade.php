@extends("frontend.layout.layout")

@section("content")
<!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1 class="page-title">@lang("service.our_services")</h1>
            <p class="page-subtitle">@lang("service.comprehensive_digital_solutions")</p>
        </div>
    </section>

    <!-- CRM Development -->

    <!-- Website Development -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center mb-5">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <img src="https://images.unsplash.com/photo-1504868584819-f8e8b4b6d7e3" alt="Website Development" class="img-fluid rounded shadow-lg">
                </div>
                <div class="col-lg-6">
                    <div class="service-badge">@lang("service.web_development")</div>
                    <h2 class="service-title mb-4">@lang("service.professional_website_development")</h2>
                    <p class="text-muted mb-4">@lang("service.website_development_description")</p>
                    <ul class="service-features">
                        <li><i class="bi bi-check-circle-fill"></i> @lang("service.responsive_mobile_design")</li>
                        <li><i class="bi bi-check-circle-fill"></i> @lang("service.ecommerce_payment_integration")</li>
                        <li><i class="bi bi-check-circle-fill"></i> @lang("service.seo_optimization_performance")</li>
                        <li><i class="bi bi-check-circle-fill"></i> @lang("service.custom_web_applications")</li>
                        <li><i class="bi bi-check-circle-fill"></i>@lang("service.maintenance_support")</li>
                    </ul>

                </div>
            </div>
        </div>
    </section>

    <!-- Additional Services -->
    <section id="skills" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <div class="section-label">@lang("home.our_expertise")</div>
                <h2 class="section-title">@lang("home.technologies_we_master")</h2>
                <p class="text-muted">@lang("home.future_proof_solutions")</p>
            </div>
            <div class="row g-4">
                <div class="col-md-3 col-sm-6">
                    <div class="tech-card">
                        <i class="bi bi-code-square tech-icon"></i>
                        <h5>@lang("home.frontend_development")</h5>
                        <p class="text-muted small">React, Angular, Vue.js, HTML5, CSS3, Bootstrap</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="tech-card">
                        <i class="bi bi-server tech-icon"></i>
                        <h5>@lang("home.backend_development")</h5>
                        <p class="text-muted small">Node.js, Python, Java, PHP, .NET Core</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="tech-card">
                        <i class="bi bi-database tech-icon"></i>
                        <h5>@lang("home.database_management")</h5>
                        <p class="text-muted small">MongoDB, PostgreSQL, MySQL, Redis</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="tech-card">
                        <i class="bi bi-cloud tech-icon"></i>
                        <h5>@lang("home.cloud_devops")</h5>
                        <p class="text-muted small">AWS, Azure, Docker, Kubernetes, CI/CD</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="tech-card">
                        <i class="bi bi-phone tech-icon"></i>
                        <h5>@lang("home.mobile_development")</h5>
                        <p class="text-muted small">React Native, Flutter, iOS, Android</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="tech-card">
                        <i class="bi bi-shield-check tech-icon"></i>
                        <h5>@lang("home.security")</h5>
                        <p class="text-muted small">OAuth, JWT, SSL/TLS, Encryption</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="tech-card">
                        <i class="bi bi-graph-up tech-icon"></i>
                        <h5>@lang("home.analytics_bi")</h5>
                        <p class="text-muted small">Power BI, Tableau, Custom Dashboards</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="tech-card">
                        <i class="bi bi-palette tech-icon"></i>
                        <h5>@lang("home.ui_ux_design")</h5>
                        <p class="text-muted small">Figma, Adobe XD, Sketch, Prototyping</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section py-5">
        <div class="container text-center">
            <h2 class="text-white mb-4">@lang("service.ready_to_transform")</h2>
            <p class="text-white-50 mb-4">@lang("service.discuss_solutions")</p>
            <a href="{{route("home")}}#contact" class="btn btn-primary btn-lg">@lang("service.schedule_consultation")</a>
        </div>
    </section>
@endsection
