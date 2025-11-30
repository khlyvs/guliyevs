@extends('frontend.layout.layout')
@section('content')

 <section class="page-header">
        <div class="container">
            <h1 class="page-title">@lang("project.our_projects")</h1>
            <p class="page-subtitle">@lang("project.comprehensive_digital_solutions")</p>
        </div>
    </section>

<section id="projects" class="py-5">
        <div class="container">

            <div class="row g-4">


               @foreach ($projects as $project)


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
@endsection
