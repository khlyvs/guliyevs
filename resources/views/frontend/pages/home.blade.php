
@extends("frontend.layout.layout")

@section("content")
    <!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="hero-overlay"></div>
        <div class="hero-image" style="background-image: url('https://images.unsplash.com/photo-1497366811353-6870744d04b2');"></div>
        <div class="container hero-content">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h1 class="hero-title animate-fade-in">@lang("home.transform_business")</h1>
                    <p class="hero-subtitle animate-fade-in-delay">@lang("home.enterprise_solutions")</p>
                    <div class="hero-buttons animate-fade-in-delay-2">
                        <a href="#contact" class="btn btn-primary btn-lg me-3">@lang("home.get_started")</a>
                        <a href="#projects" class="btn btn-outline-light btn-lg">@lang("home.view_our_work")</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0">
                    <img src="https://images.unsplash.com/photo-1559136555-9303baea8ebd" alt="Our Team" class="img-fluid rounded shadow-lg">
                </div>
                <div class="col-lg-6">
                    <div class="section-label">@lang("home.who_we_are")</div>
                    <h2 class="section-title mb-4">@lang("home.leading_web_agency")</h2>
                    <p class="text-muted mb-4">@lang("home.techforge_description")</p>
                    <p class="text-muted mb-4">@lang("home.team_commitment")</p>
                    <div class="row g-4 mt-4">
                        <div class="col-6">
                            <div class="stat-box">
                                <h3 class="stat-number">500+</h3>
                                <p class="stat-label">@lang("home.projects_delivered")</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-box">
                                <h3 class="stat-number">200+</h3>
                                <p class="stat-label">@lang("home.happy_clients")</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-box">
                                <h3 class="stat-number">50+</h3>
                                <p class="stat-label">@lang("home.team_members")</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-box">
                                <h3 class="stat-number">10+</h3>
                                <p class="stat-label">@lang("home.years_experience")</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Skills/Technologies Section -->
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

    <!-- Projects Section -->
    <section id="projects" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <div class="section-label">@lang("home.our_work")</div>
                <h2 class="section-title">@lang("home.featured_projects")</h2>
                <p class="text-muted">@lang("home.showcase_expertise")</p>
            </div>
            <div class="row g-4">

                @foreach ( $projects as $project )
                <div class="col-lg-4 col-md-6">
                    <div class="project-card">
                        <div class="project-image" style="background-image: url('{{ asset('storage/' . $project->img) }}');"></div>
                        <div class="project-content">
                            <span class="project-category">{{ $project->category->name  }}</span>
                            <h4>{{ $project->title }}</h4>
                            <a href="{{ $project->url }}" class="btn btn-outline-primary btn-sm">@lang("home.view_details")</a>
                        </div>
                    </div>
                </div>
                 @endforeach




            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-5 bg-dark text-white">
        <div class="container">
            <div class="row">
                <div class="col-lg-5 mb-5 mb-lg-0">
                    <div class="section-label text-white-50">@lang("home.get_in_touch")</div>
                    <h2 class="section-title text-white mb-4">@lang("home.lets_build_together")</h2>
                    <p class="text-white-50 mb-4">@lang("home.free_consultation")</p>
                    <div class="contact-info">

                        <div class="contact-item">
                            <i class="bi bi-envelope-fill"></i>
                            <div>
                                <h6 class="text-white">@lang("home.email")</h6>
                                <p class="text-white-50">contact@guliyevs.com</p>
                            </div>
                        </div>
                        <div class="contact-item">
                            <i class="bi bi-telephone-fill"></i>
                            <div>
                                <h6 class="text-white">@lang("home.phone")</h6>
                                <p class="text-white-50">+994 55 888 11 45</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <form class="contact-form" method="post" action="{{ route('sendmessage') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <input type="text" class="form-control" placeholder="@lang("home.your_name")" name="name" required>
                            </div>
                            <div class="col-md-6">
                                <input type="email" class="form-control" placeholder="@lang("home.your_email")" name="email" required>
                            </div>
                            <div class="col-md-6">
                                <input type="text" class="form-control" placeholder="@lang("home.phone_number")" name="number">
                            </div>
                            <div class="col-md-6">
                                <select class="form-select" name="choose" required>
                                    <option value="">@lang("home.choose")</option>
                                    <option value="crm">CRM Development</option>
                                    <option value="erp">ERP System</option>
                                    <option value="website">Website Development</option>
                                    <option value="mobile">Mobile App</option>
                                    <option value="consulting">Consulting</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <textarea class="form-control" rows="5" placeholder="@lang("home.tell_us_about_your_project")" name="message" required></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary btn-lg w-100">@lang("home.send_message")</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if(session('success'))
<script>
    @if(session('success'))
    Swal.fire({
        icon: 'success',
        title: "{{ session('success') }}",
        confirmButtonText: 'OK'
    });
    @endif
</script>
@endif

@endsection
